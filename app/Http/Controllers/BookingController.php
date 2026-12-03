<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Services\BookingSlots;
use App\Services\Payments\CheckoutGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class BookingController extends Controller
{
    public function create(Request $request, BookingSlots $slots)
    {
        $services = Service::active()->with('category')->orderBy('category_id')->orderBy('sort_order')->get();
        $selected = $services->firstWhere('slug', $request->query('service'));

        return view('bookings.create', [
            'services' => $services,
            'selected' => $selected,
            'slotTimes' => $slots->slotTimes(),
            'minDate' => $slots->earliestDate($request->user()->timezone)->toDateString(),
            'maxDate' => $slots->latestDate($request->user()->timezone)->toDateString(),
        ]);
    }

    public function store(Request $request, BookingSlots $slots, CheckoutGateway $gateway)
    {
        $config = config('everwell.booking');

        $data = $request->validate([
            'service_id' => ['required', Rule::exists('services', 'id')->where('is_active', true)],
            'session_type' => ['required', Rule::in(array_keys(config('everwell.session_types')))],
            'hours' => ['required', 'integer', "min:{$config['min_hours']}", "max:{$config['max_hours']}"],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', Rule::in($slots->slotTimes())],
            'timezone' => ['required', Rule::in(array_keys(config('everwell.timezones')))],
            'topic' => ['required', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'integrity' => ['accepted'],
            'attachments' => ['array', 'max:3'],
            'attachments.*' => ['file', 'max:'.config('everwell.uploads.max_kb'), 'mimes:'.implode(',', config('everwell.uploads.mimes'))],
        ], [
            'integrity.accepted' => 'Please confirm you understand we give feedback and guidance only.',
            'attachments.*.mimes' => 'Upload PDF, Word, ODT, RTF, TXT, PowerPoint or Excel files.',
        ]);

        $start = Carbon::createFromFormat('Y-m-d H:i', "{$data['date']} {$data['time']}", $data['timezone'])->utc();

        if (! $slots->withinWindow($start)) {
            throw ValidationException::withMessages([
                'date' => "Sessions can be booked from {$config['lead_time_hours']} hours to {$config['max_days_ahead']} days ahead.",
            ]);
        }

        $service = Service::findOrFail($data['service_id']);
        $rate = $service->effectiveRateCents();

        $booking = DB::transaction(function () use ($request, $slots, $start, $data, $service, $rate) {
            if (! $slots->hasCapacity($start, (int) $data['hours'])) {
                throw ValidationException::withMessages([
                    'time' => 'That time is fully booked. Please pick another slot.',
                ]);
            }

            $booking = $request->user()->bookings()->create([
                'service_id' => $service->id,
                'session_type' => $data['session_type'],
                'hours' => (int) $data['hours'],
                'scheduled_at' => $start,
                'timezone' => $data['timezone'],
                'topic' => $data['topic'],
                'notes' => $data['notes'] ?? null,
                'rate_cents' => $rate,
                'amount_cents' => $rate * (int) $data['hours'],
                'currency' => config('everwell.currency'),
                'status' => Booking::STATUS_PENDING_PAYMENT,
                'integrity_agreed_at' => now(),
            ]);

            foreach ($request->file('attachments', []) as $file) {
                \App\Models\Document::store($booking, $file, 'brief', $request->user());
            }

            return $booking;
        });

        return $this->startCheckout($booking, $gateway);
    }

    public function pay(Request $request, Booking $booking, CheckoutGateway $gateway)
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status !== Booking::STATUS_PENDING_PAYMENT) {
            return redirect()->route('bookings.show', $booking);
        }

        return $this->startCheckout($booking, $gateway);
    }

    public function show(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);
        $booking->load('service.category', 'tutor', 'review', 'documents');

        return view('bookings.show', compact('booking'));
    }

    public function success(Request $request, Booking $booking, CheckoutGateway $gateway)
    {
        $this->authorizeOwner($request, $booking);

        // The webhook is the source of truth; this only speeds things up if
        // the client lands here before the webhook arrives.
        $sessionId = (string) $request->query('session_id');
        if (! $booking->isPaid() && $sessionId !== '' && $sessionId === $booking->stripe_checkout_session_id) {
            try {
                $session = $gateway->retrieveSession($sessionId);
                if ($session->isPaid() && $booking->markPaid($session->paymentIntentId)) {
                    event(new \App\Events\BookingPaid($booking));
                }
            } catch (Throwable $e) {
                Log::warning('Could not confirm checkout session on return', ['booking' => $booking->reference, 'error' => $e->getMessage()]);
            }
        }

        return redirect()->route('bookings.show', $booking)
            ->with('status', $booking->fresh()->isPaid()
                ? 'Payment received. We will confirm your tutor and send a meeting link by email.'
                : 'Thanks! We are confirming your payment and will email you shortly.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);

        if ($booking->status === Booking::STATUS_PENDING_PAYMENT) {
            $booking->update(['status' => Booking::STATUS_CANCELLED]);
        }

        return redirect()->route('dashboard')->with('status', "Booking {$booking->reference} was cancelled.");
    }

    private function startCheckout(Booking $booking, CheckoutGateway $gateway)
    {
        try {
            $session = $gateway->createSession($booking);
        } catch (Throwable $e) {
            Log::error('Stripe checkout failed', ['booking' => $booking->reference, 'error' => $e->getMessage()]);

            return redirect()->route('bookings.show', $booking)
                ->with('error', 'We could not reach the payment page. Your slot is held, so please try paying again in a moment.');
        }

        $booking->update(['stripe_checkout_session_id' => $session->id]);

        return redirect()->away($session->url);
    }

    private function authorizeOwner(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id || $request->user()->is_admin, 404);
    }
}

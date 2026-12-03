<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\BookingConfirmedNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $bookings = Booking::with('user', 'service')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('reference', 'like', "%{$search}%")
                ->orWhere('topic', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"))))
            ->latest('scheduled_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function show(Booking $booking)
    {
        $booking->load('user', 'service.category', 'tutor', 'review');
        $tutors = \App\Models\Tutor::active()->get();

        return view('admin.bookings.show', compact('booking', 'tutors'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Booking::STATUSES))],
            'tutor_id' => ['nullable', 'exists:tutors,id'],
            'meeting_link' => ['nullable', 'url', 'max:255'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'notify_client' => ['sometimes', 'boolean'],
        ]);

        $wasConfirmed = $booking->status === Booking::STATUS_CONFIRMED;
        $booking->update(collect($data)->except('notify_client')->all());

        if ($booking->status === Booking::STATUS_CONFIRMED && (! $wasConfirmed || $request->boolean('notify_client'))) {
            $booking->user->notify(new BookingConfirmedNotification($booking));
        }

        return back()->with('status', "Booking {$booking->reference} updated.");
    }
}

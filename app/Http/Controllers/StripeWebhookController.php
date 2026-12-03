<?php

namespace App\Http\Controllers;

use App\Events\BookingPaid;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature'),
                (string) config('services.stripe.webhook_secret'),
            );
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            Log::warning('Rejected Stripe webhook', ['error' => $e->getMessage()]);

            return response('Invalid payload', 400);
        }

        $session = $event->data->object;

        match ($event->type) {
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded' => $this->handlePaid($session),
            'checkout.session.expired',
            'checkout.session.async_payment_failed' => $this->handleExpired($session),
            default => null,
        };

        return response('ok');
    }

    private function handlePaid(object $session): void
    {
        if (($session->payment_status ?? null) !== 'paid') {
            return; // async methods settle later and send async_payment_succeeded
        }

        $booking = $this->findBooking($session);
        if ($booking && $booking->markPaid(is_string($session->payment_intent ?? null) ? $session->payment_intent : null)) {
            event(new BookingPaid($booking));
        }
    }

    private function handleExpired(object $session): void
    {
        $booking = $this->findBooking($session);
        if ($booking && $booking->status === Booking::STATUS_PENDING_PAYMENT
            && $booking->stripe_checkout_session_id === $session->id) {
            $booking->update(['status' => Booking::STATUS_CANCELLED]);
        }
    }

    private function findBooking(object $session): ?Booking
    {
        return Booking::where('stripe_checkout_session_id', $session->id)->first()
            ?? Booking::where('reference', $session->client_reference_id ?? '')->first();
    }
}

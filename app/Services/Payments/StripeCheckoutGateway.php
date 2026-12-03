<?php

namespace App\Services\Payments;

use App\Models\Booking;
use Stripe\Checkout\Session as StripeSession;
use Stripe\StripeClient;

class StripeCheckoutGateway implements CheckoutGateway
{
    public function __construct(private StripeClient $stripe) {}

    public function createSession(Booking $booking): CheckoutSession
    {
        $booking->loadMissing('service', 'user');
        $brand = config('everwell.brand');

        $session = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $booking->user->email,
            'client_reference_id' => $booking->reference,
            'line_items' => [[
                'quantity' => $booking->hours,
                'price_data' => [
                    'currency' => $booking->currency,
                    'unit_amount' => $booking->rate_cents,
                    'product_data' => [
                        'name' => "{$booking->service->code} tutoring (1 hour)",
                        'description' => $booking->sessionTypeLabel().' with '.$brand,
                    ],
                ],
            ]],
            'metadata' => ['booking_reference' => $booking->reference],
            'payment_intent_data' => [
                'metadata' => ['booking_reference' => $booking->reference],
                'description' => "{$brand} booking {$booking->reference}",
            ],
            'success_url' => route('bookings.success', $booking).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('bookings.show', $booking).'?cancelled=1',
            'expires_at' => now()->addMinutes(60)->getTimestamp(),
        ]);

        return $this->map($session);
    }

    public function retrieveSession(string $sessionId): CheckoutSession
    {
        return $this->map($this->stripe->checkout->sessions->retrieve($sessionId));
    }

    private function map(StripeSession $session): CheckoutSession
    {
        $intent = $session->payment_intent;

        return new CheckoutSession(
            id: $session->id,
            url: $session->url,
            paymentStatus: (string) $session->payment_status,
            paymentIntentId: is_string($intent) ? $intent : $intent?->id,
            bookingReference: $session->client_reference_id ?? ($session->metadata['booking_reference'] ?? null),
        );
    }
}

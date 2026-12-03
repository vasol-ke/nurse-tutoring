<?php

namespace App\Services\Payments;

use Stripe\Checkout\Session as StripeSession;
use Stripe\StripeClient;

class StripeCheckoutGateway implements CheckoutGateway
{
    private ?StripeClient $client = null;

    /**
     * The secret key is resolved lazily so a missing key surfaces as a
     * catchable error at checkout time instead of breaking the container.
     */
    public function __construct(private string $secret) {}

    private function stripe(): StripeClient
    {
        if ($this->secret === '') {
            throw new \RuntimeException('Stripe secret key is not configured (STRIPE_SECRET in .env).');
        }

        return $this->client ??= new StripeClient($this->secret);
    }

    public function createSession(Payable $payable): CheckoutSession
    {
        $item = $payable->checkoutLineItem();
        $metadata = ['reference' => $payable->checkoutReference(), 'kind' => $payable->checkoutKind()];

        $session = $this->stripe()->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $payable->checkoutEmail(),
            'client_reference_id' => $payable->checkoutReference(),
            'line_items' => [[
                'quantity' => $item['quantity'],
                'price_data' => [
                    'currency' => $payable->checkoutCurrency(),
                    'unit_amount' => $item['unit_amount'],
                    'product_data' => ['name' => $item['name'], 'description' => $item['description']],
                ],
            ]],
            'metadata' => $metadata,
            'payment_intent_data' => [
                'metadata' => $metadata,
                'description' => config('everwell.brand').' '.$payable->checkoutReference(),
            ],
            'success_url' => $payable->checkoutSuccessUrl().'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $payable->checkoutCancelUrl(),
            'expires_at' => now()->addMinutes(60)->getTimestamp(),
        ]);

        return $this->map($session);
    }

    public function retrieveSession(string $sessionId): CheckoutSession
    {
        return $this->map($this->stripe()->checkout->sessions->retrieve($sessionId));
    }

    private function map(StripeSession $session): CheckoutSession
    {
        $intent = $session->payment_intent;

        return new CheckoutSession(
            id: $session->id,
            url: $session->url,
            paymentStatus: (string) $session->payment_status,
            paymentIntentId: is_string($intent) ? $intent : $intent?->id,
            bookingReference: $session->client_reference_id ?? ($session->metadata['reference'] ?? null),
        );
    }
}

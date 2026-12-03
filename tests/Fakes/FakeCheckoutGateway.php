<?php

namespace Tests\Fakes;

use App\Models\Booking;
use App\Services\Payments\CheckoutGateway;
use App\Services\Payments\CheckoutSession;

class FakeCheckoutGateway implements CheckoutGateway
{
    public array $created = [];
    public string $retrieveStatus = 'paid';
    public bool $fail = false;

    public function createSession(Booking $booking): CheckoutSession
    {
        if ($this->fail) {
            throw new \RuntimeException('Stripe is down');
        }

        $id = 'cs_test_'.count($this->created).'_'.$booking->reference;
        $this->created[] = $booking->reference;

        return new CheckoutSession($id, "https://checkout.stripe.test/{$id}", 'unpaid', null, $booking->reference);
    }

    public function retrieveSession(string $sessionId): CheckoutSession
    {
        return new CheckoutSession($sessionId, null, $this->retrieveStatus, 'pi_test_123');
    }
}

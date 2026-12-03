<?php

namespace Tests\Fakes;

use App\Services\Payments\CheckoutGateway;
use App\Services\Payments\CheckoutSession;
use App\Services\Payments\Payable;

class FakeCheckoutGateway implements CheckoutGateway
{
    public array $created = [];
    public array $lineItems = [];
    public string $retrieveStatus = 'paid';
    public bool $fail = false;

    public function createSession(Payable $payable): CheckoutSession
    {
        if ($this->fail) {
            throw new \RuntimeException('Stripe is down');
        }

        $ref = $payable->checkoutReference();
        $id = 'cs_test_'.count($this->created).'_'.$ref;
        $this->created[] = $ref;
        $this->lineItems[] = $payable->checkoutLineItem();

        return new CheckoutSession($id, "https://checkout.stripe.test/{$id}", 'unpaid', null, $ref);
    }

    public function retrieveSession(string $sessionId): CheckoutSession
    {
        return new CheckoutSession($sessionId, null, $this->retrieveStatus, 'pi_test_123');
    }
}

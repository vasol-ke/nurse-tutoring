<?php

namespace App\Services\Payments;

interface CheckoutGateway
{
    /** Start a hosted checkout and return where to send the client. */
    public function createSession(Payable $payable): CheckoutSession;

    /** Look up a checkout session by its id. */
    public function retrieveSession(string $sessionId): CheckoutSession;
}

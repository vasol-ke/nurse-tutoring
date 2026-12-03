<?php

namespace App\Services\Payments;

use App\Models\Booking;

interface CheckoutGateway
{
    /** Start a hosted checkout for the booking and return where to send the client. */
    public function createSession(Booking $booking): CheckoutSession;

    /** Look up a checkout session by its id. */
    public function retrieveSession(string $sessionId): CheckoutSession;
}

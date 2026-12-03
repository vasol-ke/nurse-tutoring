<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\DocumentRequest;

class PayableLocator
{
    /** Find the booking or document request a Stripe checkout session belongs to. */
    public function find(string $sessionId, ?string $reference): Booking|DocumentRequest|null
    {
        return Booking::where('stripe_checkout_session_id', $sessionId)->first()
            ?? DocumentRequest::where('stripe_checkout_session_id', $sessionId)->first()
            ?? ($reference ? (Booking::where('reference', $reference)->first() ?? DocumentRequest::where('reference', $reference)->first()) : null);
    }
}

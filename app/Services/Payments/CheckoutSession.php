<?php

namespace App\Services\Payments;

final class CheckoutSession
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $url,
        public readonly string $paymentStatus,
        public readonly ?string $paymentIntentId = null,
        public readonly ?string $bookingReference = null,
    ) {}

    public function isPaid(): bool
    {
        return $this->paymentStatus === 'paid';
    }
}

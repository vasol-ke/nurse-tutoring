<?php

namespace App\Services\Payments;

/** Anything the client can pay for through Stripe Checkout. */
interface Payable
{
    /** Short public reference, e.g. EW-ABC12345 or WR-ABC12345. */
    public function checkoutReference(): string;

    /** "booking" or "document", stored in Stripe metadata. */
    public function checkoutKind(): string;

    public function checkoutEmail(): string;

    public function checkoutCurrency(): string;

    /** @return array{name: string, description: string, unit_amount: int, quantity: int} */
    public function checkoutLineItem(): array;

    public function checkoutSuccessUrl(): string;

    public function checkoutCancelUrl(): string;
}

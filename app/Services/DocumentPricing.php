<?php

namespace App\Services;

use InvalidArgumentException;

class DocumentPricing
{
    /** Price in cents for a written support request. */
    public function quote(string $type, int $words, string $turnaround): int
    {
        $config = config("everwell.support_types.{$type}");
        $speed = config("everwell.turnarounds.{$turnaround}");

        if (! $config || ! $speed) {
            throw new InvalidArgumentException("Unknown support type or turnaround: {$type}/{$turnaround}");
        }

        $base = $config['pricing'] === 'per_1000'
            ? $config['rate_cents'] * max(1, (int) ceil($words / 1000))
            : $config['rate_cents'];

        // Round to whole dollars so prices read cleanly.
        return (int) (round($base * $speed['multiplier'] / 100) * 100);
    }

    /** Short description of how a type is priced, e.g. "$30 per 1,000 words". */
    public function describe(string $type): string
    {
        $config = config("everwell.support_types.{$type}");
        $price = \App\Support\Money::format($config['rate_cents']);

        return $config['pricing'] === 'per_1000' ? "{$price} per 1,000 words" : "{$price} flat";
    }
}

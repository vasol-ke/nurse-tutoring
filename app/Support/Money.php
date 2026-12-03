<?php

namespace App\Support;

class Money
{
    public static function format(int $cents, ?string $currency = null): string
    {
        $currency = strtoupper($currency ?? config('everwell.currency'));
        $symbol = $currency === 'USD' ? '$' : $currency.' ';

        return $symbol.number_format($cents / 100, $cents % 100 === 0 ? 0 : 2);
    }
}

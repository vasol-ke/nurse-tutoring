<?php

namespace App\Providers;

use App\Services\Payments\CheckoutGateway;
use App\Services\Payments\StripeCheckoutGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CheckoutGateway::class, function () {
            return new StripeCheckoutGateway((string) config('services.stripe.secret'));
        });
    }

    public function boot(): void
    {
    }
}

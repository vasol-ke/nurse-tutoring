<?php

namespace App\Providers;

use App\Services\Payments\CheckoutGateway;
use App\Services\Payments\StripeCheckoutGateway;
use Illuminate\Support\ServiceProvider;
use Stripe\StripeClient;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CheckoutGateway::class, function () {
            return new StripeCheckoutGateway(new StripeClient((string) config('services.stripe.secret')));
        });
    }

    public function boot(): void
    {
    }
}

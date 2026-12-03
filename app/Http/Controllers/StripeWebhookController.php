<?php

namespace App\Http\Controllers;

use App\Events\BookingPaid;
use App\Events\DocumentRequestPaid;
use App\Models\Booking;
use App\Models\DocumentRequest;
use App\Services\Payments\PayableLocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, PayableLocator $locator)
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature'),
                (string) config('services.stripe.webhook_secret'),
            );
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            Log::warning('Rejected Stripe webhook', ['error' => $e->getMessage()]);

            return response('Invalid payload', 400);
        }

        $session = $event->data->object;
        $payable = $locator->find((string) ($session->id ?? ''), $session->client_reference_id ?? null);

        if ($payable) {
            match ($event->type) {
                'checkout.session.completed',
                'checkout.session.async_payment_succeeded' => $this->handlePaid($payable, $session),
                'checkout.session.expired',
                'checkout.session.async_payment_failed' => $this->handleExpired($payable, $session),
                default => null,
            };
        }

        return response('ok');
    }

    private function handlePaid(Booking|DocumentRequest $payable, object $session): void
    {
        if (($session->payment_status ?? null) !== 'paid') {
            return; // async methods settle later and send async_payment_succeeded
        }

        $intent = is_string($session->payment_intent ?? null) ? $session->payment_intent : null;
        if ($payable->markPaid($intent)) {
            event($payable instanceof Booking ? new BookingPaid($payable) : new DocumentRequestPaid($payable));
        }
    }

    private function handleExpired(Booking|DocumentRequest $payable, object $session): void
    {
        if ($payable->status === 'pending_payment' && $payable->stripe_checkout_session_id === $session->id) {
            $payable->update(['status' => 'cancelled']);
        }
    }
}

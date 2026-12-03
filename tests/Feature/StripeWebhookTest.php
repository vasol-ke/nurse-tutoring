<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingPaidClientNotification;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsec_test_secret';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.stripe.webhook_secret' => self::SECRET]);
        $this->seed(CatalogSeeder::class);
        Notification::fake();
    }

    private function booking(): Booking
    {
        return User::factory()->create()->bookings()->create([
            'service_id' => Service::first()->id,
            'session_type' => 'exam_prep',
            'hours' => 1,
            'scheduled_at' => now()->addDays(2),
            'timezone' => 'America/New_York',
            'topic' => 'TEAS science',
            'rate_cents' => 4500,
            'amount_cents' => 4500,
            'currency' => 'usd',
            'status' => Booking::STATUS_PENDING_PAYMENT,
            'stripe_checkout_session_id' => 'cs_test_abc',
        ]);
    }

    private function send(string $type, array $object, ?string $secret = null)
    {
        $payload = json_encode(['id' => 'evt_1', 'object' => 'event', 'type' => $type, 'data' => ['object' => $object]]);
        $timestamp = time();
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret ?? self::SECRET);

        return $this->call('POST', '/stripe/webhook', [], [], [], [
            'HTTP_STRIPE_SIGNATURE' => "t={$timestamp},v1={$signature}",
            'CONTENT_TYPE' => 'application/json',
        ], $payload);
    }

    public function test_completed_checkout_marks_booking_paid_once(): void
    {
        $booking = $this->booking();
        $object = ['id' => 'cs_test_abc', 'object' => 'checkout.session', 'payment_status' => 'paid', 'payment_intent' => 'pi_123', 'client_reference_id' => $booking->reference];

        $this->send('checkout.session.completed', $object)->assertOk();
        $this->send('checkout.session.completed', $object)->assertOk();

        $booking->refresh();
        $this->assertSame(Booking::STATUS_PAID, $booking->status);
        $this->assertSame('pi_123', $booking->stripe_payment_intent_id);
        Notification::assertSentToTimes($booking->user, BookingPaidClientNotification::class, 1);
    }

    public function test_unpaid_completion_waits_for_async_payment(): void
    {
        $booking = $this->booking();
        $this->send('checkout.session.completed', ['id' => 'cs_test_abc', 'object' => 'checkout.session', 'payment_status' => 'unpaid'])->assertOk();
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->fresh()->status);
    }

    public function test_expired_checkout_frees_the_slot(): void
    {
        $booking = $this->booking();
        $this->send('checkout.session.expired', ['id' => 'cs_test_abc', 'object' => 'checkout.session', 'payment_status' => 'unpaid'])->assertOk();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_bad_signature_is_rejected(): void
    {
        $booking = $this->booking();
        $this->send('checkout.session.completed', ['id' => 'cs_test_abc', 'object' => 'checkout.session', 'payment_status' => 'paid'], 'whsec_wrong')
            ->assertStatus(400);
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->fresh()->status);
    }
}

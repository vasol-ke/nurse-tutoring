<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingPaidAdminNotification;
use App\Notifications\BookingPaidClientNotification;
use App\Services\Payments\CheckoutGateway;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Fakes\FakeCheckoutGateway;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private FakeCheckoutGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        $this->gateway = new FakeCheckoutGateway;
        $this->app->instance(CheckoutGateway::class, $this->gateway);
        Notification::fake();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'service_id' => Service::where('code', 'NCLEX-RN')->value('id'),
            'session_type' => 'exam_prep',
            'hours' => 2,
            'date' => now('America/Chicago')->addDays(3)->toDateString(),
            'time' => '18:00',
            'timezone' => 'America/Chicago',
            'topic' => 'Pharmacology and prioritization',
            'notes' => 'Exam in 3 weeks',
            'integrity' => '1',
        ], $overrides);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/book')->assertRedirect('/login');
    }

    public function test_user_can_register_and_reach_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Jane Nurse', 'email' => 'jane@example.com', 'timezone' => 'America/Denver',
            'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertSee('Jane Nurse');
    }

    public function test_booking_creates_pending_record_and_redirects_to_stripe(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/book?service=nclex-rn')->assertOk()->assertSee('Continue to secure payment');

        $response = $this->actingAs($user)->post('/book', $this->payload());

        $booking = Booking::sole();
        $response->assertRedirect("https://checkout.stripe.test/{$booking->stripe_checkout_session_id}");
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->status);
        $this->assertSame(6000, $booking->rate_cents);
        $this->assertSame(12000, $booking->amount_cents);
        $this->assertSame('18:00', $booking->localStart()->format('H:i'));
        $this->assertSame('America/Chicago', $booking->timezone);
        $this->assertNotNull($booking->integrity_agreed_at);
    }

    public function test_integrity_agreement_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/book', $this->payload(['integrity' => null]))
            ->assertSessionHasErrors('integrity');
        $this->assertSame(0, Booking::count());
    }

    public function test_bookings_must_respect_lead_time(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/book', $this->payload(['date' => now('America/Chicago')->toDateString(), 'time' => '08:00']))
            ->assertSessionHasErrors('date');
    }

    public function test_full_slots_are_rejected(): void
    {
        config(['everwell.booking.slot_capacity' => 1]);
        $this->actingAs(User::factory()->create())->post('/book', $this->payload(['hours' => 3]));

        // Starts inside the first booking's 3 hours.
        $this->actingAs(User::factory()->create())
            ->post('/book', $this->payload(['time' => '20:00', 'hours' => 1]))
            ->assertSessionHasErrors('time');

        // Starts right after it ends.
        $this->actingAs(User::factory()->create())
            ->post('/book', $this->payload(['time' => '21:00', 'hours' => 1]))
            ->assertSessionHasNoErrors();
    }

    public function test_stripe_outage_keeps_booking_and_shows_error(): void
    {
        $this->gateway->fail = true;
        $user = User::factory()->create();

        $this->actingAs($user)->post('/book', $this->payload())
            ->assertRedirect(route('bookings.show', Booking::sole()))
            ->assertSessionHas('error');
    }

    public function test_success_return_marks_paid_and_notifies(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/book', $this->payload());
        $booking = Booking::sole();

        $this->actingAs($user)
            ->get(route('bookings.success', $booking).'?session_id='.$booking->stripe_checkout_session_id)
            ->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();
        $this->assertSame(Booking::STATUS_PAID, $booking->status);
        $this->assertSame('pi_test_123', $booking->stripe_payment_intent_id);
        Notification::assertSentTo($user, BookingPaidClientNotification::class);
        Notification::assertSentOnDemand(BookingPaidAdminNotification::class);
    }

    public function test_success_return_with_wrong_session_does_not_mark_paid(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/book', $this->payload());
        $booking = Booking::sole();

        $this->actingAs($user)->get(route('bookings.success', $booking).'?session_id=cs_other');
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->fresh()->status);
    }

    public function test_clients_cannot_see_each_others_bookings(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post('/book', $this->payload());
        $booking = Booking::sole();

        $this->actingAs(User::factory()->create())->get(route('bookings.show', $booking))->assertNotFound();
        $this->actingAs($owner)->get(route('bookings.show', $booking))->assertOk()->assertSee($booking->reference);
    }

    public function test_client_can_cancel_unpaid_booking_and_retry_payment(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/book', $this->payload());
        $booking = Booking::sole();

        $this->actingAs($user)->post(route('bookings.pay', $booking))->assertRedirectContains('checkout.stripe.test');
        $this->assertCount(2, $this->gateway->created);

        $this->actingAs($user)->post(route('bookings.cancel', $booking))->assertRedirect('/dashboard');
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }
}

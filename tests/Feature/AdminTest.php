<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingConfirmedNotification;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->forceFill(['is_admin' => true])->save();
        Notification::fake();
    }

    private function paidBooking(): Booking
    {
        return User::factory()->create()->bookings()->create([
            'service_id' => Service::where('code', 'FNP')->value('id'),
            'session_type' => 'concept_tutoring',
            'hours' => 2,
            'scheduled_at' => now()->addDays(4),
            'timezone' => 'America/Los_Angeles',
            'topic' => 'Advanced pharmacology',
            'rate_cents' => 8000,
            'amount_cents' => 16000,
            'currency' => 'usd',
            'status' => Booking::STATUS_PAID,
            'paid_at' => now(),
        ]);
    }

    public function test_non_admins_are_blocked(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $booking = $this->paidBooking();

        $this->actingAs($this->admin)->get('/admin')->assertOk()->assertSee('$160')->assertSee($booking->reference);
        $this->actingAs($this->admin)->get('/admin/bookings?status=paid')->assertOk()->assertSee($booking->reference);
        $this->actingAs($this->admin)->get("/admin/bookings/{$booking->reference}")->assertOk()->assertSee('Advanced pharmacology');
        $this->actingAs($this->admin)->get('/admin/services')->assertOk()->assertSee('PMHNP');
    }

    public function test_confirming_a_booking_emails_the_client(): void
    {
        $booking = $this->paidBooking();

        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->reference}", [
            'status' => Booking::STATUS_CONFIRMED,
            'meeting_link' => 'https://zoom.us/j/123',
            'admin_notes' => 'Tutor: Sam',
        ])->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
        Notification::assertSentTo($booking->user, BookingConfirmedNotification::class);
    }

    public function test_admin_can_override_service_rate(): void
    {
        $service = Service::where('code', 'NCLEX-RN')->first();

        $this->actingAs($this->admin)->put("/admin/services/{$service->slug}", [
            'tier' => 'licensure', 'hourly_rate' => '65.50', 'is_active' => '1',
        ])->assertRedirect();

        $this->assertSame(6550, $service->fresh()->effectiveRateCents());
    }

    public function test_make_admin_command(): void
    {
        $user = User::factory()->create(['email' => 'boss@example.com']);
        $this->artisan('everwell:make-admin', ['email' => 'boss@example.com'])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
    }
}

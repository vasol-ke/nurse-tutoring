<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_cron_url_needs_the_right_token(): void
    {
        $this->get('/cron/anything')->assertNotFound();

        config(['everwell.cron_token' => 'secret-cron-token-123']);
        $this->get('/cron/wrong')->assertNotFound();
        $this->get('/cron/secret-cron-token-123')->assertOk()->assertSee('ok');
    }

    public function test_expire_unpaid_releases_old_pending_bookings(): void
    {
        $this->seed(CatalogSeeder::class);
        $booking = User::factory()->create()->bookings()->create([
            'service_id' => Service::first()->id, 'session_type' => 'exam_prep', 'hours' => 1,
            'scheduled_at' => now()->addDays(3), 'timezone' => 'America/New_York', 'topic' => 'x',
            'rate_cents' => 4500, 'amount_cents' => 4500, 'currency' => 'usd', 'status' => Booking::STATUS_PENDING_PAYMENT,
        ]);
        $booking->forceFill(['created_at' => now()->subDays(2)])->save();

        $this->artisan('everwell:expire-unpaid')->assertSuccessful();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_installer_file_is_self_contained_php(): void
    {
        $code = file_get_contents(public_path('install.php'));
        $this->assertStringContainsString("hash_equals(\$token", $code);
        $this->assertStringContainsString('installed.lock', $code);
    }
}

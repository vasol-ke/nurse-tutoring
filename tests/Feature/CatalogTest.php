<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_seeder_loads_all_fifty_credentials_and_is_rerunnable(): void
    {
        $this->assertSame(50, Service::count());
        $this->seed(CatalogSeeder::class);
        $this->assertSame(50, Service::count());
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Everwell Nursing Tutor')->assertSee('NCLEX-RN');
        $this->get('/services')->assertOk()->assertSee('Advanced practice (APRN)')->assertSee('PMHNP');
        $this->get('/services/nclex-rn')->assertOk()->assertSee('$60');
        $this->get('/policies')->assertOk()->assertSee('Academic integrity');
    }

    public function test_search_filters_services(): void
    {
        $this->get('/services?q=FNP')->assertOk()->assertSee('Family Nurse Practitioner')->assertDontSee('HESI Admission');
    }

    public function test_rates_come_from_tier_unless_overridden(): void
    {
        $service = Service::where('code', 'DNP')->first();
        $this->assertSame(10000, $service->effectiveRateCents());

        $service->update(['hourly_rate_cents' => 12500]);
        $this->assertSame(12500, $service->fresh()->effectiveRateCents());
    }

    public function test_inactive_services_are_hidden(): void
    {
        Service::where('slug', 'ged')->update(['is_active' => false]);
        $this->get('/services/ged')->assertNotFound();
    }
}

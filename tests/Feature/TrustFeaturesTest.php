<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Service;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrustFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->forceFill(['is_admin' => true])->save();
    }

    private function booking(string $status, ?Tutor $tutor = null): Booking
    {
        return User::factory()->create(['name' => 'Maria Lopez Garcia'])->bookings()->create([
            'service_id' => Service::where('code', 'NCLEX-RN')->value('id'),
            'tutor_id' => $tutor?->id,
            'session_type' => 'exam_prep',
            'hours' => 1,
            'scheduled_at' => now()->subDay(),
            'timezone' => 'America/New_York',
            'topic' => 'Priority questions',
            'rate_cents' => 6000,
            'amount_cents' => 6000,
            'currency' => 'usd',
            'status' => $status,
            'paid_at' => now()->subDays(2),
        ]);
    }

    public function test_admin_can_add_tutor_and_it_appears_publicly(): void
    {
        $this->actingAs($this->admin)->post('/admin/tutors', [
            'name' => 'Dana Brooks', 'credentials' => 'MSN, RN', 'headline' => 'NCLEX coach',
            'specialties' => 'NCLEX-RN, HESI Exit (E2)', 'years_experience' => 12,
            'license_verified' => '1', 'is_active' => '1',
        ])->assertRedirect('/admin/tutors');

        $tutor = Tutor::sole();
        $this->assertSame('dana-brooks', $tutor->slug);

        $this->get('/tutors')->assertOk()->assertSee('Dana Brooks')->assertSee('License verified');
        $this->get('/')->assertSee('Meet some of our tutors')->assertSee('Dana Brooks');
        $this->get('/services/nclex-rn')->assertSee('Dana Brooks');
        $this->get('/services/fnp')->assertDontSee('Dana Brooks');
    }

    public function test_hidden_tutors_are_not_shown(): void
    {
        Tutor::create(['name' => 'Hidden Person', 'is_active' => false]);
        $this->get('/tutors')->assertOk()->assertDontSee('Hidden Person')->assertSee('coming soon');
        $this->get('/')->assertDontSee('Meet some of our tutors');
    }

    public function test_client_sees_assigned_tutor(): void
    {
        $tutor = Tutor::create(['name' => 'Sam Patel', 'credentials' => 'DNP, APRN']);
        $booking = $this->booking(Booking::STATUS_CONFIRMED, $tutor);

        $this->actingAs($booking->user)->get(route('bookings.show', $booking))->assertSee('Your tutor')->assertSee('Sam Patel');
    }

    public function test_review_flow_requires_completed_session_and_moderation(): void
    {
        $confirmed = $this->booking(Booking::STATUS_CONFIRMED);
        $this->actingAs($confirmed->user)->post(route('bookings.review', $confirmed), ['rating' => 5])->assertForbidden();

        $booking = $this->booking(Booking::STATUS_COMPLETED);
        $this->actingAs($booking->user)->get(route('bookings.show', $booking))->assertSee('How was your session?');
        $this->actingAs($booking->user)->post(route('bookings.review', $booking), ['rating' => 5, 'comment' => 'Finally understood prioritization!'])
            ->assertSessionHas('status');

        $review = Review::sole();
        $this->assertFalse($review->is_published);
        $this->get('/')->assertDontSee('Finally understood prioritization!');

        // Second review on the same booking is refused.
        $this->actingAs($booking->user)->post(route('bookings.review', $booking), ['rating' => 1])->assertForbidden();

        $this->actingAs($this->admin)->put(route('admin.reviews.update', $review), ['is_published' => 1]);
        $this->get('/')->assertSee('Finally understood prioritization!')->assertSee('Maria G.')->assertSee('What nurses say');
        $this->get('/services/nclex-rn')->assertSee('Finally understood prioritization!');
    }

    public function test_other_clients_cannot_review_your_booking(): void
    {
        $booking = $this->booking(Booking::STATUS_COMPLETED);
        $this->actingAs(User::factory()->create())->post(route('bookings.review', $booking), ['rating' => 5])->assertNotFound();
    }

    public function test_admin_can_assign_tutor_to_booking(): void
    {
        $tutor = Tutor::create(['name' => 'Alex Kim']);
        $booking = $this->booking(Booking::STATUS_PAID);

        $this->actingAs($this->admin)->get("/admin/bookings/{$booking->reference}")->assertOk()->assertSee('Alex Kim');
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->reference}", ['status' => Booking::STATUS_PAID, 'tutor_id' => $tutor->id]);
        $this->assertSame($tutor->id, $booking->fresh()->tutor_id);
    }

    public function test_guarantee_copy_follows_config(): void
    {
        $this->get('/')->assertSee('Flexible rescheduling')->assertDontSee('First-session guarantee');
        config(['everwell.first_session_guarantee' => true]);
        $this->get('/')->assertSee('First-session guarantee');
        $this->get('/policies')->assertSee('First-session guarantee');
    }

    public function test_admin_tutor_and_review_pages_render(): void
    {
        $this->actingAs($this->admin)->get('/admin/tutors')->assertOk();
        $this->actingAs($this->admin)->get('/admin/tutors/create')->assertOk();
        $this->actingAs($this->admin)->get('/admin/reviews')->assertOk();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\DocumentRequest;
use App\Models\User;
use App\Notifications\DocumentRequestPaidNotification;
use App\Notifications\FeedbackDeliveredNotification;
use App\Services\DocumentPricing;
use App\Services\Payments\CheckoutGateway;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\Fakes\FakeCheckoutGateway;
use Tests\TestCase;

class DocumentRequestTest extends TestCase
{
    use RefreshDatabase;

    private FakeCheckoutGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        Storage::fake('local');
        Notification::fake();
        $this->gateway = new FakeCheckoutGateway;
        $this->app->instance(CheckoutGateway::class, $this->gateway);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'support_type' => 'draft_feedback',
            'turnaround' => 'standard',
            'title' => 'EBP paper on fall prevention',
            'course' => 'NUR 340',
            'citation_style' => 'APA 7',
            'word_count' => 1800,
            'questions' => 'Is my argument clear and is my evidence strong enough?',
            'drafts' => [UploadedFile::fake()->create('my-draft.docx', 120, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')],
            'integrity' => '1',
        ], $overrides);
    }

    public function test_pricing(): void
    {
        $p = new DocumentPricing;
        $this->assertSame(6000, $p->quote('draft_feedback', 1800, 'standard'));   // 2 x $30
        $this->assertSame(7500, $p->quote('draft_feedback', 1800, 'priority'));   // x1.25
        $this->assertSame(9000, $p->quote('apa_review', 2500, 'rush'));           // 3 x $20 x 1.5
        $this->assertSame(6000, $p->quote('research_help', 0, 'standard'));
    }

    public function test_public_page_and_form_render(): void
    {
        $this->get('/writing-support')->assertOk()->assertSee('Draft feedback')->assertSee('What we never do');
        $this->actingAs(User::factory()->create())->get('/feedback/new?type=apa_review')->assertOk()->assertSee('APA formatting and citation review');
    }

    public function test_client_uploads_draft_and_goes_to_checkout(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/feedback', $this->payload());

        $req = DocumentRequest::sole();
        $response->assertRedirect("https://checkout.stripe.test/{$req->stripe_checkout_session_id}");
        $this->assertSame(6000, $req->amount_cents);
        $this->assertSame(DocumentRequest::STATUS_PENDING_PAYMENT, $req->status);
        $this->assertNotNull($req->integrity_agreed_at);
        $this->assertStringContainsString('feedback and guidance only', $this->gateway->lineItems[0]['description']);

        $doc = Document::sole();
        $this->assertSame('draft', $doc->role);
        $this->assertSame('my-draft.docx', $doc->original_name);
        Storage::disk('local')->assertExists($doc->path);
    }

    public function test_draft_is_required_for_feedback_and_apa(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/feedback', $this->payload(['drafts' => []]))
            ->assertSessionHasErrors('drafts');
        $this->assertSame(0, DocumentRequest::count());
    }

    public function test_research_help_accepts_brief_only_and_is_flat_priced(): void
    {
        $this->actingAs(User::factory()->create())->post('/feedback', $this->payload([
            'support_type' => 'research_help', 'word_count' => null, 'drafts' => [],
            'briefs' => [UploadedFile::fake()->create('brief.pdf', 50, 'application/pdf')],
        ]))->assertSessionHasNoErrors();

        $this->assertSame(6000, DocumentRequest::sole()->amount_cents);
        $this->assertSame('brief', Document::sole()->role);
    }

    public function test_integrity_and_file_types_are_enforced(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/feedback', $this->payload(['integrity' => null]))->assertSessionHasErrors('integrity');
        $this->actingAs($user)->post('/feedback', $this->payload(['drafts' => [UploadedFile::fake()->create('virus.exe', 10)]]))->assertSessionHasErrors('drafts.0');
        $this->assertSame(0, DocumentRequest::count());
    }

    public function test_full_flow_payment_feedback_and_download(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($user)->post('/feedback', $this->payload());
        $req = DocumentRequest::sole();

        // Return from Stripe marks it paid and notifies.
        $this->actingAs($user)->get(route('requests.success', $req).'?session_id='.$req->stripe_checkout_session_id);
        $req->refresh();
        $this->assertSame(DocumentRequest::STATUS_PAID, $req->status);
        $this->assertTrue($req->due_back_at->between(now()->addHours(119), now()->addHours(121)));
        Notification::assertSentTo($user, DocumentRequestPaidNotification::class);

        // Admin sees it and delivers feedback.
        $this->actingAs($admin)->get('/admin')->assertSee($req->reference);
        $this->actingAs($admin)->get("/admin/requests/{$req->reference}")->assertOk()->assertSee('Feedback only.');
        $this->actingAs($admin)->post("/admin/requests/{$req->reference}/feedback", [
            'feedback_summary' => 'Strong thesis. Revise section 2 to link each study back to your PICO question.',
            'files' => [UploadedFile::fake()->create('my-draft-comments.docx', 140)],
        ])->assertRedirect();

        $req->refresh();
        $this->assertSame(DocumentRequest::STATUS_DELIVERED, $req->status);
        Notification::assertSentTo($user, FeedbackDeliveredNotification::class);

        $this->actingAs($user)->get(route('requests.show', $req))->assertSee('Your feedback is ready')->assertSee('my-draft-comments.docx');

        $feedback = Document::where('role', 'feedback')->sole();
        $this->actingAs($user)->get(route('documents.download', $feedback))->assertOk()->assertDownload('my-draft-comments.docx');
        $this->actingAs(User::factory()->create())->get(route('documents.download', $feedback))->assertNotFound();
        $this->actingAs(User::factory()->create())->get(route('requests.show', $req))->assertNotFound();
    }

    public function test_feedback_cannot_be_delivered_before_payment(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs(User::factory()->create())->post('/feedback', $this->payload());
        $req = DocumentRequest::sole();

        $this->actingAs($admin)->post("/admin/requests/{$req->reference}/feedback", ['feedback_summary' => str_repeat('Comment ', 5)])->assertStatus(422);
    }

    public function test_webhook_marks_document_request_paid(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_x']);
        $this->actingAs(User::factory()->create())->post('/feedback', $this->payload());
        $req = DocumentRequest::sole();

        $payload = json_encode(['id' => 'evt_1', 'object' => 'event', 'type' => 'checkout.session.completed', 'data' => ['object' => [
            'id' => $req->stripe_checkout_session_id, 'object' => 'checkout.session', 'payment_status' => 'paid', 'payment_intent' => 'pi_9', 'client_reference_id' => $req->reference,
        ]]]);
        $t = time();
        $this->call('POST', '/stripe/webhook', [], [], [], [
            'HTTP_STRIPE_SIGNATURE' => "t={$t},v1=".hash_hmac('sha256', "{$t}.{$payload}", 'whsec_x'),
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertOk();

        $this->assertSame(DocumentRequest::STATUS_PAID, $req->fresh()->status);
    }

    public function test_booking_accepts_brief_for_walkthrough(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/book?type=assignment_walkthrough')->assertOk()->assertSee('Assignment requirements walkthrough');
        $this->actingAs($user)->post('/book', [
            'service_id' => \App\Models\Service::where('code', 'MSN')->value('id'),
            'session_type' => 'assignment_walkthrough',
            'hours' => 1,
            'date' => now('America/New_York')->addDays(3)->toDateString(),
            'time' => '18:00',
            'timezone' => 'America/New_York',
            'topic' => 'Capstone proposal requirements',
            'integrity' => '1',
            'attachments' => [UploadedFile::fake()->create('capstone-brief.pdf', 40, 'application/pdf')],
        ])->assertSessionHasNoErrors();

        $booking = \App\Models\Booking::sole();
        $this->assertSame('capstone-brief.pdf', $booking->documents()->sole()->original_name);
        $this->actingAs($user)->get(route('bookings.show', $booking))->assertSee('capstone-brief.pdf');
    }
}

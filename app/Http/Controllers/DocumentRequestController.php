<?php

namespace App\Http\Controllers;

use App\Events\DocumentRequestPaid;
use App\Models\Document;
use App\Models\DocumentRequest;
use App\Models\Service;
use App\Services\DocumentPricing;
use App\Services\Payments\CheckoutGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class DocumentRequestController extends Controller
{
    public function create(Request $request, DocumentPricing $pricing)
    {
        $types = config('everwell.support_types');
        $type = array_key_exists($request->query('type'), $types) ? $request->query('type') : 'draft_feedback';

        return view('requests.create', [
            'types' => $types,
            'selectedType' => old('support_type', $type),
            'services' => Service::active()->with('category')->orderBy('category_id')->orderBy('sort_order')->get(),
            'pricing' => $pricing,
        ]);
    }

    public function store(Request $request, DocumentPricing $pricing, CheckoutGateway $gateway)
    {
        $uploads = config('everwell.uploads');
        $types = config('everwell.support_types');

        $data = $request->validate([
            'support_type' => ['required', Rule::in(array_keys($types))],
            'turnaround' => ['required', Rule::in(array_keys(config('everwell.turnarounds')))],
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('is_active', true)],
            'title' => ['required', 'string', 'max:200'],
            'course' => ['nullable', 'string', 'max:120'],
            'citation_style' => ['nullable', Rule::in(config('everwell.citation_styles'))],
            'word_count' => ['nullable', 'integer', 'min:0', 'max:'.$uploads['max_words']],
            'questions' => ['required', 'string', 'min:10', 'max:3000'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            'drafts' => ['array', 'max:'.$uploads['max_files']],
            'drafts.*' => ['file', 'max:'.$uploads['max_kb'], 'mimes:'.implode(',', $uploads['mimes'])],
            'briefs' => ['array', 'max:'.$uploads['max_files']],
            'briefs.*' => ['file', 'max:'.$uploads['max_kb'], 'mimes:'.implode(',', $uploads['mimes'])],
            'integrity' => ['accepted'],
        ], [
            'integrity.accepted' => 'Please confirm you understand we give feedback and guidance only.',
            'drafts.*.mimes' => 'Upload PDF, Word, ODT, RTF, TXT, PowerPoint or Excel files.',
            'briefs.*.mimes' => 'Upload PDF, Word, ODT, RTF, TXT, PowerPoint or Excel files.',
            'questions.min' => 'Tell us a little more about what you want feedback on.',
        ]);

        $type = $types[$data['support_type']];
        $drafts = $request->file('drafts', []);
        $briefs = $request->file('briefs', []);

        if ($type['needs'] === 'draft' && count($drafts) === 0) {
            throw ValidationException::withMessages(['drafts' => 'Upload the draft you wrote so we can review it.']);
        }
        if ($type['needs'] === 'brief' && count($drafts) + count($briefs) === 0) {
            throw ValidationException::withMessages(['briefs' => 'Upload your assignment brief, rubric or outline.']);
        }
        if ($type['pricing'] === 'per_1000' && empty($data['word_count'])) {
            throw ValidationException::withMessages(['word_count' => 'Enter the word count of your draft.']);
        }

        $words = (int) ($data['word_count'] ?? 0);
        $amount = $pricing->quote($data['support_type'], $words, $data['turnaround']);

        $docRequest = DB::transaction(function () use ($request, $data, $words, $amount, $drafts, $briefs) {
            $docRequest = $request->user()->documentRequests()->create([
                'service_id' => $data['service_id'] ?? null,
                'support_type' => $data['support_type'],
                'turnaround' => $data['turnaround'],
                'title' => $data['title'],
                'course' => $data['course'] ?? null,
                'citation_style' => $data['citation_style'] ?? null,
                'word_count' => $words,
                'questions' => $data['questions'],
                'due_date' => $data['due_date'] ?? null,
                'amount_cents' => $amount,
                'currency' => config('everwell.currency'),
                'status' => DocumentRequest::STATUS_PENDING_PAYMENT,
                'integrity_agreed_at' => now(),
            ]);

            foreach ($drafts as $file) {
                Document::store($docRequest, $file, 'draft', $request->user());
            }
            foreach ($briefs as $file) {
                Document::store($docRequest, $file, 'brief', $request->user());
            }

            return $docRequest;
        });

        return $this->startCheckout($docRequest, $gateway);
    }

    public function show(Request $request, DocumentRequest $docRequest)
    {
        $this->authorizeOwner($request, $docRequest);
        $docRequest->load('service', 'tutor', 'documents');

        return view('requests.show', ['req' => $docRequest]);
    }

    public function pay(Request $request, DocumentRequest $docRequest, CheckoutGateway $gateway)
    {
        $this->authorizeOwner($request, $docRequest);

        if ($docRequest->status !== DocumentRequest::STATUS_PENDING_PAYMENT) {
            return redirect()->route('requests.show', $docRequest);
        }

        return $this->startCheckout($docRequest, $gateway);
    }

    public function success(Request $request, DocumentRequest $docRequest, CheckoutGateway $gateway)
    {
        $this->authorizeOwner($request, $docRequest);

        $sessionId = (string) $request->query('session_id');
        if (! $docRequest->isPaid() && $sessionId !== '' && $sessionId === $docRequest->stripe_checkout_session_id) {
            try {
                $session = $gateway->retrieveSession($sessionId);
                if ($session->isPaid() && $docRequest->markPaid($session->paymentIntentId)) {
                    event(new DocumentRequestPaid($docRequest));
                }
            } catch (Throwable $e) {
                Log::warning('Could not confirm checkout session on return', ['request' => $docRequest->reference, 'error' => $e->getMessage()]);
            }
        }

        return redirect()->route('requests.show', $docRequest)
            ->with('status', $docRequest->fresh()->isPaid()
                ? 'Payment received. Your files are with our team and you\'ll get an email when feedback is ready.'
                : 'Thanks! We are confirming your payment and will email you shortly.');
    }

    public function cancel(Request $request, DocumentRequest $docRequest)
    {
        $this->authorizeOwner($request, $docRequest);

        if ($docRequest->status === DocumentRequest::STATUS_PENDING_PAYMENT) {
            $docRequest->update(['status' => DocumentRequest::STATUS_CANCELLED]);
        }

        return redirect()->route('dashboard')->with('status', "Request {$docRequest->reference} was cancelled.");
    }

    private function startCheckout(DocumentRequest $docRequest, CheckoutGateway $gateway)
    {
        try {
            $session = $gateway->createSession($docRequest);
        } catch (Throwable $e) {
            Log::error('Stripe checkout failed', ['request' => $docRequest->reference, 'error' => $e->getMessage()]);

            return redirect()->route('requests.show', $docRequest)
                ->with('error', 'We could not reach the payment page. Your files are saved, so please try paying again in a moment.');
        }

        $docRequest->update(['stripe_checkout_session_id' => $session->id]);

        return redirect()->away($session->url);
    }

    private function authorizeOwner(Request $request, DocumentRequest $docRequest): void
    {
        abort_unless($docRequest->user_id === $request->user()->id || $request->user()->is_admin, 404);
    }
}

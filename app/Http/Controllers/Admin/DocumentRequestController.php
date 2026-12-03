<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentRequest;
use App\Models\Tutor;
use App\Notifications\FeedbackDeliveredNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $requests = DocumentRequest::with('user', 'tutor')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw('due_back_at is null')->orderBy('due_back_at')->latest()
            ->paginate(25)->withQueryString();

        return view('admin.requests.index', compact('requests', 'status'));
    }

    public function show(DocumentRequest $docRequest)
    {
        $docRequest->load('user', 'service', 'tutor', 'documents.uploader');

        return view('admin.requests.show', ['req' => $docRequest, 'tutors' => Tutor::active()->get()]);
    }

    public function update(Request $request, DocumentRequest $docRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(DocumentRequest::STATUSES))],
            'tutor_id' => ['nullable', 'exists:tutors,id'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $docRequest->update($data);

        return back()->with('status', "Request {$docRequest->reference} updated.");
    }

    public function deliver(Request $request, DocumentRequest $docRequest)
    {
        $uploads = config('everwell.uploads');

        $request->validate([
            'feedback_summary' => ['required', 'string', 'min:20', 'max:10000'],
            'files' => ['array', 'max:'.$uploads['max_files']],
            'files.*' => ['file', 'max:'.$uploads['max_kb'], 'mimes:'.implode(',', $uploads['mimes'])],
        ]);

        abort_unless(in_array($docRequest->status, [DocumentRequest::STATUS_PAID, DocumentRequest::STATUS_IN_REVIEW, DocumentRequest::STATUS_DELIVERED], true), 422, 'Only paid requests can receive feedback.');

        foreach ($request->file('files', []) as $file) {
            Document::store($docRequest, $file, 'feedback', $request->user());
        }

        $first = $docRequest->delivered_at === null;
        $docRequest->update([
            'feedback_summary' => $request->input('feedback_summary'),
            'status' => DocumentRequest::STATUS_DELIVERED,
            'delivered_at' => $docRequest->delivered_at ?? now(),
        ]);

        if ($first || $request->boolean('notify_client')) {
            $docRequest->user->notify(new FeedbackDeliveredNotification($docRequest));
        }

        return back()->with('status', 'Feedback delivered to the client.');
    }
}

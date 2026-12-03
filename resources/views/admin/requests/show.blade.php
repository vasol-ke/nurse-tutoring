@extends('layouts.admin')
@section('title', 'Request '.$req->reference)

@php use App\Models\DocumentRequest as DR; use App\Support\Money; $up = config('everwell.uploads'); @endphp

@section('content')
<div class="container">
    <div class="page-head">
        <div class="breadcrumbs"><a href="{{ route('admin.requests.index') }}">Feedback requests</a></div>
        <h1 style="font-size:2rem">{{ $req->reference }} <span class="tag tag-{{ $req->statusClass() }}">{{ $req->statusLabel() }}</span></h1>
    </div>
    <div class="layout-2">
        <div class="stack">
            <div class="card">
                <dl class="details">
                    <dt>Client</dt><dd>{{ $req->user->name }} &middot; <a href="mailto:{{ $req->user->email }}">{{ $req->user->email }}</a></dd>
                    <dt>Service</dt><dd>{{ $req->typeLabel() }} &middot; {{ $req->turnaroundLabel() }} &middot; {{ Money::format($req->amount_cents, $req->currency) }}</dd>
                    <dt>Title</dt><dd>{{ $req->title }}</dd>
                    <dt>Program / course</dt><dd>{{ collect([$req->service?->code, $req->course])->filter()->join(' · ') ?: '—' }}</dd>
                    <dt>Words / style</dt><dd>{{ $req->word_count ? number_format($req->word_count) : '—' }} &middot; {{ $req->citation_style ?? '—' }}</dd>
                    <dt>Client's questions</dt><dd style="white-space:pre-line">{{ $req->questions }}</dd>
                    <dt>Due to instructor</dt><dd>{{ $req->due_date?->format('M j, Y') ?? 'Not given' }}</dd>
                    <dt>Feedback due back</dt><dd>{{ $req->due_back_at?->setTimezone('America/New_York')->format('D M j, g:i A T') ?? 'After payment' }}</dd>
                    <dt>Integrity agreement</dt><dd>{{ $req->integrity_agreed_at?->format('M j, Y g:i A') ?? 'No' }}</dd>
                    <dt>Files</dt><dd>@include('requests._files', ['files' => $req->documents])</dd>
                </dl>
            </div>

            <form method="POST" action="{{ route('admin.requests.deliver', $req) }}" enctype="multipart/form-data" class="card">
                @csrf
                <h3>{{ $req->delivered_at ? 'Update feedback' : 'Deliver feedback' }}</h3>
                <div class="notice small" style="margin-bottom:1rem"><strong>Feedback only.</strong> Use comments, questions and suggestions on the client's own file. Don't rewrite passages, add new content, or send any text the client could submit as their own.</div>
                <div class="form-row"><label for="feedback_summary">Summary for the client</label>
                    <textarea id="feedback_summary" name="feedback_summary" style="min-height:160px" required placeholder="Strengths, the top 3 things to revise, and where to find the comments.">{{ old('feedback_summary', $req->feedback_summary) }}</textarea></div>
                <div class="form-row"><label for="files">Commented files</label><input type="file" id="files" name="files[]" multiple>
                    <div class="hint">The client's file with your margin comments, or a separate feedback sheet. Up to {{ $up['max_files'] }} files.</div></div>
                @if ($req->delivered_at)<div class="form-row"><label class="check"><input type="checkbox" name="notify_client" value="1"> <span>Email the client again</span></label></div>@endif
                <button class="btn btn-teal" @disabled(! $req->isPaid())>{{ $req->delivered_at ? 'Save feedback' : 'Send feedback to client' }}</button>
                @unless ($req->isPaid())<p class="hint">Available once the client has paid.</p>@endunless
            </form>
        </div>

        <form method="POST" action="{{ route('admin.requests.update', $req) }}" class="card summary">
            @csrf @method('PUT')
            <h3>Manage</h3>
            <div class="form-row"><label for="status">Status</label>
                <select id="status" name="status">@foreach (DR::STATUSES as $v => $l)<option value="{{ $v }}" @selected($req->status === $v)>{{ $l }}</option>@endforeach</select>
                <div class="hint">Refunds are issued in the Stripe dashboard.</div></div>
            <div class="form-row"><label for="tutor_id">Assigned tutor</label>
                <select id="tutor_id" name="tutor_id"><option value="">Not assigned</option>
                    @foreach ($tutors as $t)<option value="{{ $t->id }}" @selected($req->tutor_id == $t->id)>{{ $t->name }}</option>@endforeach
                </select></div>
            <div class="form-row"><label for="admin_notes">Internal notes</label><textarea id="admin_notes" name="admin_notes">{{ old('admin_notes', $req->admin_notes) }}</textarea></div>
            <button class="btn btn-teal btn-block">Save</button>
        </form>
    </div>
</div>
@endsection

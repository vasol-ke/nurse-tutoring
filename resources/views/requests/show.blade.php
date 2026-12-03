@extends('layouts.app')
@section('title', 'Request '.$req->reference)

@php use App\Models\DocumentRequest as DR; use App\Support\Money; $tz = auth()->user()->timezone; @endphp

@section('content')
<div class="container" style="max-width:860px">
    <div class="page-head">
        <div class="breadcrumbs"><a href="{{ route('dashboard') }}">My bookings</a></div>
        <h1 style="font-size:2rem">{{ $req->title }} <span class="tag tag-{{ $req->statusClass() }}">{{ $req->statusLabel() }}</span></h1>
        <p class="muted" style="margin:0">{{ $req->typeLabel() }} &middot; {{ $req->reference }}</p>
    </div>

    @if (request()->boolean('cancelled') && $req->status === DR::STATUS_PENDING_PAYMENT)
        <div class="alert alert-error">Payment was not completed. Your files are saved, so you can try again below.</div>
    @endif

    @if ($req->status === DR::STATUS_DELIVERED)
        <div class="card" style="border-color:var(--teal-100);background:linear-gradient(180deg,var(--teal-50),#fff 120px)">
            <div class="eyebrow">Your feedback is ready</div>
            @if ($req->tutor)<p class="small" style="margin-top:-.25rem">From <strong>{{ $req->tutor->name }}</strong>{{ $req->tutor->credentials ? ', '.$req->tutor->credentials : '' }}</p>@endif
            <div style="white-space:pre-line">{{ $req->feedback_summary }}</div>
            @if ($req->documents->where('role', 'feedback')->isNotEmpty())
                <h3 style="margin-top:1.25rem">Feedback files</h3>
                @include('requests._files', ['files' => $req->documents->where('role', 'feedback')])
            @endif
            <p class="muted small" style="margin:1rem 0 0">Questions about a comment? Email <a href="mailto:{{ config('everwell.support_email') }}?subject={{ $req->reference }}">{{ config('everwell.support_email') }}</a> within 7 days and your tutor will clarify.</p>
        </div>
    @endif

    <div class="card" style="margin-top:1.5rem">
        <dl class="details">
            <dt>Service</dt><dd>{{ $req->typeLabel() }} &middot; {{ $req->turnaroundLabel() }}</dd>
            @if ($req->service || $req->course)<dt>Program / course</dt><dd>{{ collect([$req->service?->code, $req->course])->filter()->join(' · ') }}</dd>@endif
            @if ($req->word_count)<dt>Word count</dt><dd>{{ number_format($req->word_count) }} &middot; {{ $req->citation_style }}</dd>@endif
            <dt>Your questions</dt><dd style="white-space:pre-line">{{ $req->questions }}</dd>
            <dt>Price</dt><dd><strong>{{ Money::format($req->amount_cents, $req->currency) }}</strong></dd>
            @if ($req->due_back_at && $req->status !== DR::STATUS_DELIVERED)<dt>Feedback due by</dt><dd>{{ $req->due_back_at->setTimezone($tz)->format('l, F j \a\t g:i A T') }}</dd>@endif
            <dt>Your files</dt><dd>@include('requests._files', ['files' => $req->documents->whereIn('role', ['draft', 'brief'])])</dd>
        </dl>

        @if ($req->status === DR::STATUS_PENDING_PAYMENT)
            <div class="inline-form" style="margin-top:1.5rem">
                <form method="POST" action="{{ route('requests.pay', $req) }}">@csrf<button class="btn">Pay {{ Money::format($req->amount_cents, $req->currency) }}</button></form>
                <form method="POST" action="{{ route('requests.cancel', $req) }}">@csrf<button class="btn btn-danger">Cancel request</button></form>
            </div>
        @elseif (in_array($req->status, [DR::STATUS_PAID, DR::STATUS_IN_REVIEW]))
            <p class="notice" style="margin-top:1.5rem">Your files are with our team. We'll email you as soon as your feedback is ready.</p>
        @endif
    </div>
</div>
@endsection

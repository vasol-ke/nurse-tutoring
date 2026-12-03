@extends('layouts.admin')
@section('title', 'Booking '.$booking->reference)

@php use App\Models\Booking; use App\Support\Money; @endphp

@section('content')
<div class="container">
    <div class="page-head">
        <div class="breadcrumbs"><a href="{{ route('admin.bookings.index') }}">Bookings</a></div>
        <h1>{{ $booking->reference }} @include('partials.status')</h1>
    </div>
    <div class="layout-2">
        <div class="card">
            <dl class="details">
                <dt>Client</dt><dd>{{ $booking->user->name }} &middot; <a href="mailto:{{ $booking->user->email }}">{{ $booking->user->email }}</a>@if ($booking->user->phone) &middot; {{ $booking->user->phone }}@endif</dd>
                <dt>Subject</dt><dd>{{ $booking->service->code }}: {{ $booking->service->name }} <span class="muted">({{ $booking->service->category->name }})</span></dd>
                <dt>Type of help</dt><dd>{{ $booking->sessionTypeLabel() }}</dd>
                <dt>Client's time</dt><dd>{{ $booking->localStart()->format('l, F j, Y g:i A T') }}, {{ $booking->hours }}h</dd>
                <dt>Eastern time</dt><dd>{{ $booking->scheduled_at->copy()->setTimezone('America/New_York')->format('D M j, g:i A T') }}</dd>
                <dt>Topic</dt><dd>{{ $booking->topic }}</dd>
                <dt>Client notes</dt><dd style="white-space:pre-line">{{ $booking->notes ?: '—' }}</dd>
                <dt>Amount</dt><dd>{{ Money::format($booking->amount_cents, $booking->currency) }} ({{ Money::format($booking->rate_cents, $booking->currency) }}/hr)</dd>
                <dt>Paid</dt><dd>{{ $booking->paid_at?->setTimezone('America/New_York')->format('M j, Y g:i A T') ?? 'Not paid' }}</dd>
                <dt>Stripe</dt><dd class="small">
                    @if ($booking->stripe_payment_intent_id)
                        <a href="https://dashboard.stripe.com/payments/{{ $booking->stripe_payment_intent_id }}" target="_blank" rel="noopener">{{ $booking->stripe_payment_intent_id }}</a>
                    @else {{ $booking->stripe_checkout_session_id ?? '—' }} @endif
                </dd>
                @if ($booking->review)<dt>Client review</dt><dd>{{ $booking->review->rating }}/5 {{ $booking->review->comment ? '· '.$booking->review->comment : '' }}</dd>@endif
                <dt>Integrity policy accepted</dt><dd>{{ $booking->integrity_agreed_at?->format('M j, Y g:i A') ?? 'No' }}</dd>
            </dl>
        </div>
        <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="card">
            @csrf @method('PUT')
            <h3>Manage</h3>
            <div class="form-row"><label for="status">Status</label>
                <select id="status" name="status">
                    @foreach (Booking::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $booking->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="hint">Setting "Confirmed" emails the client with the meeting link. Refunds are issued in the Stripe dashboard.</div>
            </div>
            <div class="form-row"><label for="tutor_id">Assigned tutor</label>
                <select id="tutor_id" name="tutor_id">
                    <option value="">Not assigned yet</option>
                    @foreach ($tutors as $t)
                        <option value="{{ $t->id }}" @selected(old('tutor_id', $booking->tutor_id) == $t->id)>{{ $t->name }}{{ $t->credentials ? ', '.$t->credentials : '' }}</option>
                    @endforeach
                </select>
                <div class="hint">The client sees the tutor's profile on their booking page. <a href="{{ route('admin.tutors.create') }}">Add a tutor</a></div>
            </div>
            <div class="form-row"><label for="meeting_link">Meeting link</label><input id="meeting_link" name="meeting_link" type="url" value="{{ old('meeting_link', $booking->meeting_link) }}" placeholder="https://zoom.us/j/..."></div>
            <div class="form-row"><label for="admin_notes">Internal notes (tutor assigned, etc.)</label><textarea id="admin_notes" name="admin_notes">{{ old('admin_notes', $booking->admin_notes) }}</textarea></div>
            @if ($booking->status === Booking::STATUS_CONFIRMED)
                <div class="form-row"><label class="check"><input type="checkbox" name="notify_client" value="1"> <span>Email the client again</span></label></div>
            @endif
            <button class="btn btn-teal btn-block">Save</button>
        </form>
    </div>
</div>
@endsection

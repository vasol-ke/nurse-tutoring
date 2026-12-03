@extends('layouts.app')
@section('title', 'Booking '.$booking->reference)

@php use App\Models\Booking; use App\Support\Money; @endphp

@section('content')
<div class="container" style="max-width:820px">
    <div class="page-head">
        <div class="breadcrumbs"><a href="{{ route('dashboard') }}">My bookings</a></div>
        <h1>Booking {{ $booking->reference }} @include('partials.status')</h1>
    </div>

    @if (request()->boolean('cancelled') && $booking->status === Booking::STATUS_PENDING_PAYMENT)
        <div class="alert alert-error">Payment was not completed. Your slot is held for a short time, so you can try again below.</div>
    @endif

    <div class="card">
        <dl class="details">
            <dt>Subject</dt><dd>{{ $booking->service->code }}: {{ $booking->service->name }}</dd>
            <dt>Type of help</dt><dd>{{ $booking->sessionTypeLabel() }}</dd>
            <dt>When</dt><dd>{{ $booking->localStart()->format('l, F j, Y \a\t g:i A T') }} ({{ $booking->hours }} hour{{ $booking->hours > 1 ? 's' : '' }})</dd>
            <dt>Topic</dt><dd>{{ $booking->topic }}</dd>
            @if ($booking->notes)<dt>Notes</dt><dd style="white-space:pre-line">{{ $booking->notes }}</dd>@endif
            @if ($booking->documents->isNotEmpty())<dt>Your files</dt><dd>@include('requests._files', ['files' => $booking->documents])</dd>@endif
            <dt>Price</dt><dd>{{ Money::format($booking->rate_cents, $booking->currency) }} &times; {{ $booking->hours }} = <strong>{{ Money::format($booking->amount_cents, $booking->currency) }}</strong></dd>
            @if ($booking->paid_at)<dt>Paid</dt><dd>{{ $booking->paid_at->setTimezone($booking->timezone)->format('M j, Y g:i A T') }}</dd>@endif
            @if ($booking->meeting_link && in_array($booking->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]))
                <dt>Meeting link</dt><dd><a href="{{ $booking->meeting_link }}" target="_blank" rel="noopener">{{ $booking->meeting_link }}</a></dd>
            @endif
        </dl>

        @if ($booking->status === Booking::STATUS_PENDING_PAYMENT)
            <div class="inline-form" style="margin-top:1.5rem">
                <form method="POST" action="{{ route('bookings.pay', $booking) }}">@csrf<button class="btn">Pay {{ Money::format($booking->amount_cents, $booking->currency) }}</button></form>
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}">@csrf<button class="btn btn-danger">Cancel booking</button></form>
            </div>
        @elseif ($booking->status === Booking::STATUS_PAID)
            <p class="notice" style="margin-top:1.5rem">Payment received. We're matching you with a tutor and will email your meeting link before the session.</p>
        @endif
    </div>

    @if ($booking->tutor)
        <h2 style="font-size:1.25rem;margin-top:2rem">Your tutor</h2>
        @include('partials.tutor-card', ['tutor' => $booking->tutor, 'bioLimit' => 400])
    @endif

    @if ($booking->review)
        <div class="card" style="margin-top:2rem"><h3>Your review</h3>@include('partials.stars', ['rating' => $booking->review->rating])@if ($booking->review->comment)<p style="margin:.5rem 0 0">{{ $booking->review->comment }}</p>@endif</div>
    @elseif ($booking->canBeReviewed())
        <form method="POST" action="{{ route('bookings.review', $booking) }}" class="card" style="margin-top:2rem">
            @csrf
            <h3>How was your session?</h3>
            <p class="muted small">Your review helps other nurses find the right help. We show your first name and last initial only.</p>
            <div class="form-row">
                <div class="star-input" role="radiogroup" aria-label="Rating">
                    @for ($i = 5; $i >= 1; $i--)
                        <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" @checked(old('rating') == $i) required><label for="rating-{{ $i }}" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">★</label>
                    @endfor
                </div>
                @error('rating')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-row"><label for="comment">Comments <span class="muted">(optional)</span></label><textarea id="comment" name="comment" maxlength="1500">{{ old('comment') }}</textarea></div>
            <button class="btn btn-teal">Submit review</button>
        </form>
    @endif

    <p class="muted small" style="margin-top:1rem">Need to reschedule or cancel a paid session? Email <a href="mailto:{{ config('everwell.support_email') }}?subject=Booking%20{{ $booking->reference }}">{{ config('everwell.support_email') }}</a> with your reference. See our <a href="{{ route('policies') }}#refunds">refund policy</a>.</p>
</div>
@endsection

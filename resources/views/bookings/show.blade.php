@extends('layouts.app')
@section('title', 'Booking '.$booking->reference)

@php use App\Models\Booking; use App\Support\Money; @endphp

@section('content')
<div class="container" style="max-width:820px">
    <div class="page-head">
        <p class="small"><a href="{{ route('dashboard') }}">My bookings</a></p>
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

    <p class="muted small" style="margin-top:1rem">Need to reschedule or cancel a paid session? Email <a href="mailto:{{ config('everwell.support_email') }}?subject=Booking%20{{ $booking->reference }}">{{ config('everwell.support_email') }}</a> with your reference. See our <a href="{{ route('policies') }}#refunds">refund policy</a>.</p>
</div>
@endsection

@extends('layouts.app')
@section('title', $service->code.' tutoring')
@section('description', $service->code.' tutoring and exam prep: '.$service->description)

@php use App\Support\Money; $guarantee = config('everwell.first_session_guarantee'); @endphp

@section('content')
<div class="container">
    <div class="page-head">
        <div class="breadcrumbs"><a href="{{ route('services.index') }}">Subjects</a> / <a href="{{ route('services.index') }}#{{ $service->category->slug }}">{{ $service->category->name }}</a></div>
        <span class="code-pill" style="margin-bottom:.75rem">{{ $service->code }}</span>
        <h1>{{ $service->code }} tutoring</h1>
        <p class="lead">{{ $service->name }}. {{ $service->description }}</p>
        @if ($service->reviews_count > 0)
            @include('partials.stars', ['rating' => $service->reviews_avg_rating, 'count' => $service->reviews_count])
        @endif
    </div>

    <div class="layout-2">
        <div class="stack">
            <div class="card">
                <h2 style="font-size:1.35rem">How we can help</h2>
                <div class="grid grid-2" style="gap:.75rem;margin-top:1rem">
                    @foreach (config('everwell.session_types') as $label)
                        <div style="display:flex;gap:.6rem;align-items:flex-start"><span style="color:var(--teal);width:22px;flex-shrink:0">@include('partials.icon', ['name' => 'check-circle'])</span><span>{{ $label }}</span></div>
                    @endforeach
                </div>
                <p class="muted small" style="margin:1.25rem 0 0">Tell us your course, exam date and weak areas when you book, and we'll match you with a tutor who knows {{ $service->code }} well.</p>
            </div>

            @if ($tutors->isNotEmpty())
                <h2 style="font-size:1.35rem;margin-top:2rem">{{ $service->code }} tutors</h2>
                <div class="grid grid-2">@foreach ($tutors as $tutor)@include('partials.tutor-card', ['bioLimit' => 120])@endforeach</div>
            @endif

            @if ($reviews->isNotEmpty())
                <h2 style="font-size:1.35rem;margin-top:2rem">Reviews</h2>
                <div class="grid grid-2">@foreach ($reviews as $review)@include('partials.review-card')@endforeach</div>
            @endif

            <div class="notice small">@include('partials.icon', ['name' => 'shield', 'size' => 18]) We coach and explain. We don't complete graded work or sit exams for students. <a href="{{ route('policies') }}#integrity">Academic integrity policy</a></div>
        </div>
        <aside class="card summary">
            <div class="stat">{{ Money::format($service->effectiveRateCents()) }}<span class="muted" style="font-size:1rem;font-weight:500"> / hour</span></div>
            <p class="muted small">{{ $service->tierLabel() }} rate. Book 1 to {{ config('everwell.booking.max_hours') }} hours at a time.</p>
            <a class="btn btn-block" href="{{ route('bookings.create', ['service' => $service->slug]) }}">Book a {{ $service->code }} session</a>
            <ul class="assure">
                <li>Live 1-on-1 video session</li>
                <li>{{ $guarantee ? 'First-session guarantee' : 'Free reschedule up to 24h before' }}</li>
                <li>Secure payment with Stripe</li>
            </ul>
        </aside>
    </div>

    @if ($related->isNotEmpty())
        <section class="section">
            <h2>Related subjects</h2>
            <div class="grid grid-3">
                @foreach ($related as $service)
                    @include('partials.service-card')
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

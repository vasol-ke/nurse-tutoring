@extends('layouts.app')
@section('title', $service->code.' tutoring')
@section('description', $service->code.' tutoring and exam prep: '.$service->description)

@section('content')
<div class="container">
    <div class="page-head">
        <p class="small"><a href="{{ route('services.index') }}">Services</a> / <a href="{{ route('services.index') }}#{{ $service->category->slug }}">{{ $service->category->name }}</a></p>
        <h1>{{ $service->code }} tutoring</h1>
        <p class="muted" style="font-size:1.1rem">{{ $service->name }}. {{ $service->description }}</p>
    </div>

    <div class="layout-2">
        <div class="stack">
            <div class="card">
                <h2>What we can help with</h2>
                <ul>
                    @foreach (config('everwell.session_types') as $label)
                        <li>{{ $label }}</li>
                    @endforeach
                </ul>
                <p class="muted small" style="margin:0">Tell us your course, exam date and weak areas when you book, and we'll match you with a tutor who knows {{ $service->code }} well.</p>
            </div>
            <div class="notice small">We coach and explain. We don't complete graded work or sit exams for students. <a href="{{ route('policies') }}#integrity">Academic integrity policy</a></div>
        </div>
        <aside class="card summary">
            <div class="stat">{{ \App\Support\Money::format($service->effectiveRateCents()) }}<span class="muted" style="font-size:1rem;font-weight:400"> / hour</span></div>
            <p class="muted small">{{ $service->tierLabel() }} rate. Book 1 to {{ config('everwell.booking.max_hours') }} hours at a time.</p>
            <a class="btn" style="width:100%" href="{{ route('bookings.create', ['service' => $service->slug]) }}">Book {{ $service->code }} session</a>
        </aside>
    </div>

    @if ($related->isNotEmpty())
        <section class="section">
            <h2>Related</h2>
            <div class="grid grid-4">
                @foreach ($related as $service)
                    @include('partials.service-card')
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

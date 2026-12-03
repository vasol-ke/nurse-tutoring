@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="container">
        <h1>Pass your nursing exams with a tutor in your corner.</h1>
        <p class="lead">Book one-on-one tutoring and exam prep for every step of a U.S. nursing career, from the TEAS and HESI A2 to the NCLEX, NP boards, DNP coursework and specialty certifications.</p>
        <div class="hero-actions">
            <a class="btn btn-lg" href="{{ route('bookings.create') }}">Book a session</a>
            <a class="btn btn-lg btn-outline" href="{{ route('services.index') }}">Browse {{ $categories->sum(fn ($c) => $c->services->count()) }} subjects</a>
        </div>
        <div class="trust">
            <span>&#10003; Experienced nurse educators</span>
            <span>&#10003; Sessions in your time zone</span>
            <span>&#10003; Secure payment with Stripe</span>
        </div>
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <div>
            <h2>Popular right now</h2>
            <p class="muted" style="margin:0">The exams and programs nurses book us for most.</p>
        </div>
        <a href="{{ route('services.index') }}">See all services &rarr;</a>
    </div>
    <div class="grid grid-3">
        @foreach ($featured as $service)
            @include('partials.service-card')
        @endforeach
    </div>
</section>

<section class="section container" id="how-it-works">
    <h2>How it works</h2>
    <div class="grid grid-4">
        <div class="card"><div class="step-num">1</div><h3>Pick your subject</h3><p class="muted small" style="margin:0">Choose the exam, program or certification you're working on.</p></div>
        <div class="card"><div class="step-num">2</div><h3>Choose a time</h3><p class="muted small" style="margin:0">Select a date, start time and session length in your own time zone.</p></div>
        <div class="card"><div class="step-num">3</div><h3>Pay securely</h3><p class="muted small" style="margin:0">Checkout is handled by Stripe. We never see your card details.</p></div>
        <div class="card"><div class="step-num">4</div><h3>Meet your tutor</h3><p class="muted small" style="margin:0">We match you with a specialist and email your video link.</p></div>
    </div>
</section>

<section class="section container">
    <h2>Every stage of the nursing pathway</h2>
    <div class="grid grid-3">
        @foreach ($categories as $category)
            <a class="card" href="{{ route('services.index') }}#{{ $category->slug }}">
                <h3>{{ $category->name }}</h3>
                <p class="muted small">{{ $category->description }}</p>
                <p class="small" style="margin:0">{{ $category->services->pluck('code')->take(6)->join(', ') }}@if ($category->services->count() > 6) and more @endif</p>
            </a>
        @endforeach
    </div>
</section>

<section class="section container">
    <div class="notice">
        <h3>Learning support, done the right way</h3>
        <p style="margin:0">Our tutors explain concepts, work through practice questions with you, build study plans and give feedback on drafts you wrote yourself. We do not take exams, quizzes or graded assignments on anyone's behalf. <a href="{{ route('policies') }}#integrity">Read our academic integrity policy</a>.</p>
    </div>
</section>
@endsection

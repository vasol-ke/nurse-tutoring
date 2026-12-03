@extends('layouts.app')

@php
    use App\Support\Money;
    $catIcons = ['entrance-and-prerequisite-exams' => 'clipboard', 'nurse-aide-and-allied-health' => 'heart', 'licensure-and-nclex' => 'license', 'degree-and-bridge-programs' => 'cap', 'advanced-practice-aprn' => 'stethoscope', 'specialty-and-life-support-certifications' => 'pulse'];
    $subjectCount = $categories->sum(fn ($c) => $c->services->count());
    $guarantee = config('everwell.first_session_guarantee');
@endphp

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="eyebrow">Nursing tutoring, made personal</div>
            <h1>Pass your nursing exams with a tutor <em>in your corner.</em></h1>
            <p class="lead">One-on-one tutoring, exam prep and expert feedback on your own papers, for every step of a U.S. nursing career: TEAS and HESI A2, NCLEX, RN-to-BSN and MSN coursework, NP boards, DNP projects and specialty certifications.</p>
            <div class="hero-actions">
                <a class="btn btn-lg" href="{{ route('bookings.create') }}">Book a session @include('partials.icon', ['name' => 'arrow-right', 'size' => 18])</a>
                <a class="btn btn-lg btn-outline" href="{{ route('services.index') }}">Browse {{ $subjectCount }} subjects</a>
            </div>
            <ul class="hero-points">
                <li>@include('partials.icon', ['name' => 'check-circle']) Nursing-only tutors</li>
                <li>@include('partials.icon', ['name' => 'check-circle']) Sessions in your time zone</li>
                <li>@include('partials.icon', ['name' => 'check-circle']) Free reschedule up to 24h before</li>
            </ul>
        </div>
        <div class="hero-card" aria-label="Example booking">
            <span class="hc-badge">Example booking</span>
            <div class="hc-head">
                <div class="hc-icon">@include('partials.icon', ['name' => 'video', 'size' => 24])</div>
                <div><strong>NCLEX-RN exam prep</strong><div class="muted small">Live 1-on-1 video session</div></div>
            </div>
            <div class="hc-row"><span>Focus</span><strong>Pharmacology &amp; prioritization</strong></div>
            <div class="hc-row"><span>When</span><strong>Tue, 7:00 PM Central</strong></div>
            <div class="hc-row"><span>Length</span><strong>2 hours</strong></div>
            <div class="hc-row"><span>Rate</span><strong>{{ Money::format((int) config('everwell.tiers.licensure.rate_cents')) }}/hr</strong></div>
            <div class="hc-total"><span>Total</span><span>{{ Money::format(2 * (int) config('everwell.tiers.licensure.rate_cents')) }}</span></div>
            <div class="hc-float"><i>@include('partials.icon', ['name' => 'lock', 'size' => 16])</i> Paid securely with Stripe</div>
        </div>
    </div>
</section>

<div class="container trust-strip">
    <div class="inner">
        <div class="trust-item"><div class="ti-icon">@include('partials.icon', ['name' => 'license'])</div><div><strong>Nurse educators</strong><span>Tutors with U.S. nursing credentials</span></div></div>
        <div class="trust-item"><div class="ti-icon">@include('partials.icon', ['name' => 'refresh'])</div><div><strong>{{ $guarantee ? 'First-session guarantee' : 'Flexible rescheduling' }}</strong><span>{{ $guarantee ? 'Not a fit? Refund or a new tutor' : 'Free changes up to 24 hours before' }}</span></div></div>
        <div class="trust-item"><div class="ti-icon">@include('partials.icon', ['name' => 'lock'])</div><div><strong>Secure checkout</strong><span>Card payments handled by Stripe</span></div></div>
        <div class="trust-item"><div class="ti-icon">@include('partials.icon', ['name' => 'shield'])</div><div><strong>Integrity first</strong><span>We teach. We never do graded work.</span></div></div>
    </div>
</div>

<section class="section container">
    <div class="section-head">
        <div>
            <div class="eyebrow">Most booked</div>
            <h2>Popular right now</h2>
            <p>The exams and programs nurses come to us for most.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="{{ route('services.index') }}">See all subjects &rarr;</a>
    </div>
    <div class="grid grid-3">
        @foreach ($featured as $service)
            @include('partials.service-card')
        @endforeach
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <div>
            <div class="eyebrow">Writing and assignment support</div>
            <h2>Feedback on the work you wrote</h2>
            <p>Upload your draft or assignment brief and get clear, expert comments back so you can revise it yourself.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="{{ route('writing.index') }}">How it works &rarr;</a>
    </div>
    <div class="grid grid-4">
        <a class="card" href="{{ route('requests.create', ['type' => 'draft_feedback']) }}"><div class="cat-icon">@include('partials.icon', ['name' => 'chat'])</div><h3>Draft feedback</h3><p class="muted small" style="margin:0">Structure, argument, evidence and clarity.</p></a>
        <a class="card" href="{{ route('requests.create', ['type' => 'apa_review']) }}"><div class="cat-icon">@include('partials.icon', ['name' => 'clipboard'])</div><h3>APA review</h3><p class="muted small" style="margin:0">Formatting, in-text citations and references.</p></a>
        <a class="card" href="{{ route('requests.create', ['type' => 'research_help']) }}"><div class="cat-icon">@include('partials.icon', ['name' => 'book'])</div><h3>Research help</h3><p class="muted small" style="margin:0">Search strategy, sources and paper planning.</p></a>
        <a class="card" href="{{ route('bookings.create', ['type' => 'assignment_walkthrough']) }}"><div class="cat-icon">@include('partials.icon', ['name' => 'video'])</div><h3>Assignment walkthrough</h3><p class="muted small" style="margin:0">Live session on the brief and rubric.</p></a>
    </div>
</section>

<section class="band" id="how-it-works">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">Simple from start to finish</div>
                <h2>How it works</h2>
                <p>Book in about two minutes. No sales calls, no subscriptions.</p>
            </div>
        </div>
        <div class="grid grid-4">
            <div class="step"><div class="step-num">1</div><h3>Pick your subject</h3><p class="muted small">Choose the exam, program or certification you're working on.</p></div>
            <div class="step"><div class="step-num">2</div><h3>Choose a time</h3><p class="muted small">Pick a date, start time and session length in your own time zone.</p></div>
            <div class="step"><div class="step-num">3</div><h3>Pay securely</h3><p class="muted small">Checkout is handled by Stripe. We never see your card details.</p></div>
            <div class="step"><div class="step-num">4</div><h3>Meet your tutor</h3><p class="muted small">We match you with a specialist and email your video link.</p></div>
        </div>
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <div>
            <div class="eyebrow">From CNA to DNP</div>
            <h2>Every stage of the nursing pathway</h2>
            <p>One nursing-only team for {{ $subjectCount }} exams, programs and certifications.</p>
        </div>
    </div>
    <div class="grid grid-3">
        @foreach ($categories as $category)
            <a class="card cat-card" href="{{ route('services.index') }}#{{ $category->slug }}">
                <div class="cat-icon">@include('partials.icon', ['name' => $catIcons[$category->slug] ?? 'book'])</div>
                <h3>{{ $category->name }}</h3>
                <p class="muted small" style="margin:0">{{ $category->description }}</p>
                <div class="codes">
                    @foreach ($category->services->take(6) as $s)<span>{{ $s->code }}</span>@endforeach
                    @if ($category->services->count() > 6)<span>+{{ $category->services->count() - 6 }} more</span>@endif
                </div>
            </a>
        @endforeach
    </div>
</section>

@if ($tutors->isNotEmpty())
<section class="section container">
    <div class="section-head">
        <div>
            <div class="eyebrow">Real nurses, real experience</div>
            <h2>Meet some of our tutors</h2>
            <p>Every tutor holds U.S. nursing credentials in the subjects they teach.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="{{ route('tutors.index') }}">All tutors &rarr;</a>
    </div>
    <div class="grid grid-3">
        @foreach ($tutors as $tutor)
            @include('partials.tutor-card')
        @endforeach
    </div>
</section>
@endif

@if ($reviews->isNotEmpty())
<section class="section container">
    <div class="section-head">
        <div>
            <div class="eyebrow">From our students</div>
            <h2>What nurses say</h2>
        </div>
        <div class="rating-big"><span class="num">{{ number_format($rating['average'], 1) }}</span><div>@include('partials.stars', ['rating' => $rating['average']])<div class="muted small">from {{ $rating['count'] }} verified {{ \Illuminate\Support\Str::plural('review', $rating['count']) }}</div></div></div>
    </div>
    <div class="grid grid-3">
        @foreach ($reviews as $review)
            @include('partials.review-card')
        @endforeach
    </div>
</section>
@endif

<section class="section container">
    <div class="promise">
        <div class="seal">@include('partials.icon', ['name' => 'shield', 'stroke' => 1.6])</div>
        <div>
            <h3 style="font-size:1.35rem">Our integrity promise</h3>
            <p>Our tutors explain concepts, work through practice questions, build study plans and give feedback on drafts you wrote yourself. We never write papers, provide model answers, or take exams, quizzes or graded assignments for anyone, so your license and your degree are always your own. <a href="{{ route('policies') }}#integrity" style="color:#FFB4A6">Read the policy</a></p>
        </div>
    </div>
</section>

<section class="section container" id="faq">
    <div class="layout-2" style="align-items:start">
        <div class="faq">
            <div class="eyebrow">Questions</div>
            <h2>Frequently asked</h2>
            <details open><summary>How are sessions delivered?</summary><p>Live over video. After you pay, we match you with a tutor for your subject and email a meeting link before the session.</p></details>
            <details><summary>Can I choose my session length?</summary><p>Yes. Book 1 to {{ config('everwell.booking.max_hours') }} hours at a time, starting any hour between {{ config('everwell.booking.first_slot_hour') }} AM and {{ config('everwell.booking.last_slot_hour') - 12 }} PM in your time zone.</p></details>
            <details><summary>What if I need to reschedule?</summary><p>Reschedule or cancel free of charge up to 24 hours before your session. See our <a href="{{ route('policies') }}#refunds">refund policy</a> for details.</p></details>
            <details><summary>Can you write my paper or do my assignment?</summary><p>No. We give feedback on work you wrote, help with research and APA, and walk you through what an assignment asks for. We never write, rewrite or complete work for you to submit, and we don't sit exams.</p></details>
            <details><summary>How does draft feedback work?</summary><p>Upload your draft and the rubric, pick a turnaround, and pay. A nurse educator returns your file with margin comments plus a summary of what to revise. You can ask follow-up questions for 7 days.</p></details>
            <details><summary>Is my payment secure?</summary><p>Yes. Payments are processed by Stripe, a PCI Level 1 provider. Your card details never touch our servers.</p></details>
        </div>
        <aside class="card summary" style="top:96px">
            <div class="eyebrow">Transparent pricing</div>
            <h3 style="font-size:1.25rem">Pay by the hour</h3>
            <dl style="margin-top:1rem">
                @foreach (config('everwell.tiers') as $tier)
                    <dt>{{ $tier['label'] }}</dt><dd>{{ Money::format($tier['rate_cents']) }}/hr</dd>
                @endforeach
            </dl>
            <p class="muted small" style="margin:1rem 0">Foundation covers entrance and aide exams, Licensure covers NCLEX and pre-licensure programs, Advanced covers MSN, NP and specialty boards, Doctoral covers DNP and PhD.</p>
            <a class="btn btn-teal btn-block" href="{{ route('services.index') }}">Find your subject</a>
        </aside>
    </div>
</section>

<section class="container cta-band">
    <div class="inner">
        <div>
            <h2>Ready to study smarter?</h2>
            <p>Book your first session today. It takes about two minutes.</p>
        </div>
        <a class="btn btn-lg" href="{{ route('bookings.create') }}">Book a session</a>
    </div>
</section>
@endsection

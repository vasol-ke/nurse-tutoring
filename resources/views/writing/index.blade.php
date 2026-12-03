@extends('layouts.app')
@section('title', 'Writing and assignment support')
@section('description', 'Feedback on nursing papers you wrote, APA formatting review, research help and assignment walkthroughs. Feedback and guidance only.')

@php use App\Support\Money; $icons = ['draft_feedback' => 'chat', 'apa_review' => 'clipboard', 'research_help' => 'book']; @endphp

@section('content')
<div class="container">
    <div class="page-head">
        <div class="eyebrow">Writing and assignment support</div>
        <h1>Get expert feedback on your own work</h1>
        <p class="lead">Upload a draft you wrote or your assignment brief. A nurse educator reviews it and sends back clear comments and next steps, so you can revise it yourself and hand in work that's truly yours.</p>
    </div>

    <div class="grid grid-2x">
        @foreach ($types as $type)
            <div class="card" style="display:flex;flex-direction:column">
                <div class="cat-icon" style="width:46px;height:46px;border-radius:14px;background:var(--teal-50);color:var(--teal);display:grid;place-items:center;margin-bottom:1rem">@include('partials.icon', ['name' => $icons[$type['key']] ?? 'book'])</div>
                <h2 style="font-size:1.3rem">{{ $type['label'] }}</h2>
                <p class="muted">{{ $type['summary'] }}</p>
                <ul class="assure" style="margin:0 0 1rem;flex:1">@foreach ($type['includes'] as $line)<li>{{ $line }}</li>@endforeach</ul>
                <div class="sc-foot" style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line-2);padding-top:1rem">
                    <span class="price">{{ $type['price'] }}</span>
                    <a class="btn btn-sm" href="{{ route('requests.create', ['type' => $type['key']]) }}">Upload and start</a>
                </div>
            </div>
        @endforeach
        <div class="card" style="display:flex;flex-direction:column">
            <div style="width:46px;height:46px;border-radius:14px;background:var(--coral-50);color:var(--coral);display:grid;place-items:center;margin-bottom:1rem">@include('partials.icon', ['name' => 'video'])</div>
            <h2 style="font-size:1.3rem">Assignment walkthrough session</h2>
            <p class="muted">A live one-on-one session where a tutor goes through your assignment brief and rubric with you, so you know exactly what's being asked before you start writing.</p>
            <ul class="assure" style="margin:0 0 1rem;flex:1">
                <li>Break down the prompt, rubric and grading criteria</li>
                <li>Talk through how to approach and structure your work</li>
                <li>Plan your research and timeline</li>
                <li>Upload the brief when you book so your tutor can prepare</li>
            </ul>
            <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line-2);padding-top:1rem">
                <span class="price">From {{ Money::format((int) config('everwell.tiers.foundation.rate_cents')) }} <small>/ hour</small></span>
                <a class="btn btn-sm btn-teal" href="{{ route('bookings.create', ['type' => 'assignment_walkthrough']) }}">Book a session</a>
            </div>
        </div>
    </div>

    <section class="section-tight section">
        <h2>How written feedback works</h2>
        <div class="grid grid-4" style="margin-top:1.25rem">
            <div class="step"><div class="step-num">1</div><h3>Upload your work</h3><p class="muted small">Your draft, outline or brief, plus the rubric if you have it.</p></div>
            <div class="step"><div class="step-num">2</div><h3>Choose a turnaround</h3><p class="muted small">5 days, 3 days or 48 hours. You see the price before you pay.</p></div>
            <div class="step"><div class="step-num">3</div><h3>A tutor reviews it</h3><p class="muted small">A nurse educator adds comments and suggestions to your file.</p></div>
            <div class="step"><div class="step-num">4</div><h3>Revise it yourself</h3><p class="muted small">Download your feedback and ask follow-up questions for 7 days.</p></div>
        </div>
    </section>

    <section class="section-tight section">
        <div class="grid grid-2x">
            <div class="card" style="border-color:var(--teal-100)">
                <h3 style="color:var(--teal-deep)">What you get</h3>
                <ul class="assure" style="margin:0">
                    <li>Comments and questions in the margins of your file</li>
                    <li>A summary of strengths and what to revise first</li>
                    <li>Examples of how to fix a pattern, using your own sentences</li>
                    <li>Research strategies and sources for you to read</li>
                </ul>
            </div>
            <div class="card" style="border-color:#F1B8B2">
                <h3 style="color:var(--danger)">What we never do</h3>
                <ul style="margin:0;padding-left:1.1rem;color:var(--ink-2)">
                    <li>Write, rewrite or finish papers, care plans or discussion posts</li>
                    <li>Provide "model" or sample papers to submit</li>
                    <li>Write annotated bibliographies or outlines for you to hand in</li>
                    <li>Take quizzes or exams, or log in to your school accounts</li>
                </ul>
            </div>
        </div>
        <p class="muted small" style="margin-top:1rem">Using a tutor for feedback is allowed by most nursing programs, the same way a campus writing center is. Check your course policy if you're unsure. <a href="{{ route('policies') }}#integrity">Read our academic integrity policy</a>.</p>
    </section>
</div>
@endsection

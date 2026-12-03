@extends('layouts.app')
@section('title', 'Policies')

@section('content')
<div class="container" style="max-width:820px">
    <div class="page-head"><div class="eyebrow">The fine print, in plain English</div><h1>Policies</h1></div>

    <section class="card stack" id="integrity">
        <h2>Academic integrity</h2>
        <p>{{ config('everwell.brand') }} provides tutoring, exam preparation and study coaching. Our goal is for you to understand the material and pass on your own merit.</p>
        <p><strong>We will:</strong> explain concepts, walk through practice questions and rationales, help you build a study plan, comment on drafts you wrote and suggest how to improve them, check your APA formatting and citations, help you plan research and find sources to read, explain what an assignment brief and rubric are asking for, and run mock exams.</p>
        <p><strong>We will not:</strong> write, rewrite, paraphrase or finish assignments, papers, care plans, discussion posts, annotated bibliographies or projects; provide model or sample papers; take quizzes, tests or exams for you; log in to your school or testing accounts; or share live exam content. Feedback is given as comments and suggestions on your own work, never as text to submit.</p>
        <p>By uploading a file you confirm it is your own work or material your instructor gave you.</p>
        <p>Every client agrees to these terms when booking. We will end and refund any session that asks us to break them, and we may refuse future bookings.</p>
    </section>

    <section class="card stack section" id="refunds" style="margin-top:1.5rem">
        <h2>Cancellations and refunds</h2>
        @if (config('everwell.first_session_guarantee'))
            <p><strong>First-session guarantee.</strong> If your first hour with us isn't a good fit, tell us within 48 hours and choose a full refund for that hour or a free hour with a different tutor.</p>
        @endif
        <p>Cancel or reschedule free of charge up to 24 hours before your session starts by emailing <a href="mailto:{{ config('everwell.support_email') }}">{{ config('everwell.support_email') }}</a> with your booking reference. Cancellations within 24 hours are refunded at 50%. If we cannot match you with a tutor, you get a full refund.</p>
        <p>Refunds go back to the original card through Stripe and usually arrive within 5 to 10 business days.</p>
    </section>

    <section class="card stack section" id="privacy" style="margin-top:1.5rem">
        <h2>Privacy</h2>
        <p>We collect your name, email, phone number, time zone and the details you share about your studies, only to arrange and deliver your sessions. Payments are processed by Stripe; we never receive or store your card number. We don't sell your data. Email us to see or delete what we hold about you.</p>
    </section>

    <section class="card stack section" id="contact" style="margin-top:1.5rem">
        <h2>Contact</h2>
        <p>{{ config('everwell.brand') }} &middot; {{ config('everwell.domain') }}<br><a href="mailto:{{ config('everwell.support_email') }}">{{ config('everwell.support_email') }}</a></p>
    </section>
</div>
@endsection

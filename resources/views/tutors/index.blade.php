@extends('layouts.app')
@section('title', 'Our tutors')

@section('content')
<div class="container">
    <div class="page-head">
        <div class="eyebrow">Our team</div>
        <h1>Meet our tutors</h1>
        <p class="lead">Nurses and nurse educators with U.S. credentials in the subjects they teach. When you book, we match you with the best fit for your exam or course.</p>
    </div>
    @if ($tutors->isEmpty())
        <div class="card center" style="padding:3rem">
            <div style="width:56px;margin:0 auto 1rem;color:var(--teal)">@include('partials.icon', ['name' => 'users', 'size' => 56])</div>
            <h3>Tutor profiles are coming soon</h3>
            <p class="muted" style="margin:0 auto;max-width:460px">We're adding our team's profiles. In the meantime you can book any subject and we'll match you with a specialist.</p>
            <a class="btn" href="{{ route('bookings.create') }}" style="margin-top:1.25rem">Book a session</a>
        </div>
    @else
        <div class="grid grid-3">
            @foreach ($tutors as $tutor)
                @include('partials.tutor-card', ['bioLimit' => 400])
            @endforeach
        </div>
    @endif
</div>
@endsection

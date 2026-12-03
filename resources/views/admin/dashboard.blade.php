@extends('layouts.admin')
@section('title', 'Admin')

@php use App\Support\Money; @endphp

@section('content')
<div class="container">
    <div class="page-head"><h1>Overview</h1></div>

    <div class="grid grid-4">
        <div class="card"><div class="stat">{{ Money::format($stats['revenue_month']) }}</div><div class="stat-label">Revenue this month</div></div>
        <div class="card"><div class="stat">{{ Money::format($stats['revenue_total']) }}</div><div class="stat-label">Revenue all time</div></div>
        <div class="card"><div class="stat">{{ $stats['needs_tutor'] }}</div><div class="stat-label">Paid, needs a tutor</div></div>
        <div class="card"><div class="stat">{{ $stats['feedback_due'] }}</div><div class="stat-label">Feedback requests open</div></div>
        <div class="card"><div class="stat">{{ $stats['upcoming'] }}</div><div class="stat-label">Upcoming sessions</div></div>
        <div class="card"><div class="stat">{{ $stats['clients'] }}</div><div class="stat-label">Client accounts</div></div>
    </div>

    <section class="section">
        <div class="section-head"><h2 style="margin:0">Feedback due</h2><a href="{{ route('admin.requests.index') }}">All &rarr;</a></div>
        @include('admin.requests._table', ['requests' => $feedbackQueue, 'empty' => 'No feedback requests waiting.'])
    </section>

    <section class="section">
        <div class="section-head"><h2 style="margin:0">Paid sessions waiting for a tutor</h2><a href="{{ route('admin.bookings.index', ['status' => 'paid']) }}">All &rarr;</a></div>
        @include('admin.bookings._table', ['bookings' => $needsAction, 'empty' => 'Nothing waiting. Nice work.'])
    </section>

    <section class="section">
        <div class="section-head"><h2 style="margin:0">Next confirmed sessions</h2><a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}">All &rarr;</a></div>
        @include('admin.bookings._table', ['bookings' => $nextSessions, 'empty' => 'No confirmed sessions coming up.'])
    </section>
</div>
@endsection

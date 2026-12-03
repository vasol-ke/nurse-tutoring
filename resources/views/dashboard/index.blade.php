@extends('layouts.app')
@section('title', 'My bookings')

@php use App\Support\Money; @endphp

@section('content')
<div class="container">
    <div class="page-head section-head">
        <div>
            <h1>My bookings</h1>
            <p class="muted" style="margin:0">Hi {{ auth()->user()->name }}. Times are shown in each booking's time zone. <a href="{{ route('profile') }}">Edit profile</a></p>
        </div>
        <a class="btn" href="{{ route('bookings.create') }}">Book a session</a>
    </div>

    <h2>Upcoming</h2>
    @if ($upcoming->isEmpty())
        <div class="card"><p style="margin:0">No upcoming sessions. <a href="{{ route('services.index') }}">Browse subjects</a> to book one.</p></div>
    @else
        @include('dashboard._table', ['bookings' => $upcoming])
    @endif

    @if ($past->isNotEmpty())
        <h2 class="section">Past and cancelled</h2>
        @include('dashboard._table', ['bookings' => $past])
    @endif
</div>
@endsection

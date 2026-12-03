@extends('layouts.app')

@section('admin-bar')
<div class="admin-bar">
    <div class="container">
        <strong>Admin</strong>
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Overview</a>
        <a href="{{ route('admin.bookings.index') }}" @class(['active' => request()->routeIs('admin.bookings.*')])>Bookings</a>
        <a href="{{ route('admin.requests.index') }}" @class(['active' => request()->routeIs('admin.requests.*')])>Feedback requests</a>
        <a href="{{ route('admin.tutors.index') }}" @class(['active' => request()->routeIs('admin.tutors.*')])>Tutors</a>
        <a href="{{ route('admin.reviews.index') }}" @class(['active' => request()->routeIs('admin.reviews.*')])>Reviews</a>
        <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>Services and pricing</a>
    </div>
</div>
@endsection

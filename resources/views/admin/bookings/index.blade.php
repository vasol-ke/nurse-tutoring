@extends('layouts.admin')
@section('title', 'Bookings')

@section('content')
<div class="container">
    <div class="page-head"><h1>Bookings</h1></div>
    <form method="GET" class="filters">
        <input type="search" name="q" value="{{ $search }}" placeholder="Reference, client or topic" aria-label="Search">
        <select name="status" aria-label="Status">
            <option value="">All statuses</option>
            @foreach (\App\Models\Booking::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm">Filter</button>
    </form>
    @include('admin.bookings._table', ['bookings' => $bookings])
    <div class="pagination">
        @if ($bookings->previousPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $bookings->previousPageUrl() }}">&larr; Newer</a>@endif
        <span class="muted small" style="align-self:center">Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>
        @if ($bookings->nextPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $bookings->nextPageUrl() }}">Older &rarr;</a>@endif
    </div>
</div>
@endsection

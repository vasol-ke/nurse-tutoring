@extends('layouts.admin')
@section('title', 'Feedback requests')

@section('content')
<div class="container">
    <div class="page-head"><h1>Feedback requests</h1><p class="muted">Draft feedback, APA reviews and research help, soonest due first.</p></div>
    <form method="GET" class="filters">
        <select name="status" aria-label="Status"><option value="">All statuses</option>
            @foreach (\App\Models\DocumentRequest::STATUSES as $v => $l)<option value="{{ $v }}" @selected($status === $v)>{{ $l }}</option>@endforeach
        </select>
        <button class="btn btn-sm btn-teal">Filter</button>
    </form>
    @include('admin.requests._table', ['requests' => $requests])
    <div class="pagination">
        @if ($requests->previousPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $requests->previousPageUrl() }}">&larr; Previous</a>@endif
        @if ($requests->nextPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $requests->nextPageUrl() }}">Next &rarr;</a>@endif
    </div>
</div>
@endsection

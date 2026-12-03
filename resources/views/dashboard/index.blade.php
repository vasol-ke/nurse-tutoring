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
        <div class="inline-form"><a class="btn btn-outline" href="{{ route('requests.create') }}">Get feedback</a><a class="btn" href="{{ route('bookings.create') }}">Book a session</a></div>
    </div>

    <h2>Upcoming sessions</h2>
    @if ($upcoming->isEmpty())
        <div class="card"><p style="margin:0">No upcoming sessions. <a href="{{ route('services.index') }}">Browse subjects</a> to book one.</p></div>
    @else
        @include('dashboard._table', ['bookings' => $upcoming])
    @endif

    <h2 class="section" style="padding-top:2.5rem">Feedback requests</h2>
    @if ($requests->isEmpty())
        <div class="card"><p style="margin:0">No feedback requests yet. <a href="{{ route('writing.index') }}">Get feedback on a draft</a>.</p></div>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Reference</th><th>Service</th><th>Title</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($requests as $r)
                    <tr>
                        <td>{{ $r->reference }}</td>
                        <td>{{ $r->typeLabel() }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->title, 50) }}</td>
                        <td>{{ \App\Support\Money::format($r->amount_cents, $r->currency) }}</td>
                        <td><span class="tag tag-{{ $r->statusClass() }}">{{ $r->statusLabel() }}</span></td>
                        <td><a class="btn btn-sm btn-ghost" href="{{ route('requests.show', $r) }}">{{ $r->status === 'pending_payment' ? 'Pay' : ($r->status === 'delivered' ? 'Read feedback' : 'View') }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($past->isNotEmpty())
        <h2 class="section">Past and cancelled</h2>
        @include('dashboard._table', ['bookings' => $past])
    @endif
</div>
@endsection

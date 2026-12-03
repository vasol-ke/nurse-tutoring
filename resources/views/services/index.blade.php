@extends('layouts.app')
@section('title', 'Services')

@section('content')
<div class="container">
    <div class="page-head">
        <h1>Tutoring and exam prep services</h1>
        <p class="muted">Hourly one-on-one sessions for every U.S. nursing exam, program and credential.</p>
        <form method="GET" action="{{ route('services.index') }}" class="filters">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search e.g. NCLEX, FNP, TEAS" aria-label="Search services">
            <button class="btn btn-sm" type="submit">Search</button>
            @if ($search !== '')<a class="btn btn-sm btn-ghost" href="{{ route('services.index') }}">Clear</a>@endif
        </form>
    </div>

    @forelse ($categories as $category)
        <section class="category-block" id="{{ $category->slug }}">
            <h2>{{ $category->name }}</h2>
            <p class="muted">{{ $category->description }}</p>
            <div class="grid grid-3">
                @foreach ($category->services as $service)
                    @include('partials.service-card')
                @endforeach
            </div>
        </section>
    @empty
        <p>No services match "{{ $search }}". <a href="{{ route('services.index') }}">Show all services</a>.</p>
    @endforelse
</div>
@endsection

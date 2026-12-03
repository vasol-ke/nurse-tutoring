@extends('layouts.app')
@section('title', 'Subjects')

@section('content')
<div class="container">
    <div class="page-head">
        <div class="eyebrow">{{ $categories->sum(fn ($c) => $c->services->count()) }} subjects</div>
        <h1>Tutoring and exam prep</h1>
        <p class="lead">Hourly one-on-one sessions for every U.S. nursing exam, program and credential.</p>
        <form method="GET" action="{{ route('services.index') }}" class="filters" style="margin-top:1.25rem">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search e.g. NCLEX, FNP, TEAS" aria-label="Search subjects">
            <button class="btn btn-teal btn-sm" type="submit">Search</button>
            @if ($search !== '')<a class="btn btn-sm btn-ghost" href="{{ route('services.index') }}">Clear</a>@endif
        </form>
        @if ($search === '')
            <nav class="pill-nav" aria-label="Categories">
                @foreach ($categories as $category)<a href="#{{ $category->slug }}">{{ $category->name }}</a>@endforeach
            </nav>
        @endif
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
        <div class="card"><p style="margin:0">No subjects match "{{ $search }}". <a href="{{ route('services.index') }}">Show all subjects</a>.</p></div>
    @endforelse
</div>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | @endif{{ config('everwell.brand') }}</title>
    <meta name="description" content="@yield('description', 'One-on-one tutoring and exam prep for U.S. nursing students and nurses: TEAS, HESI, NCLEX, RN-to-BSN, MSN, NP boards, DNP and specialty certifications.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="logo"><span class="logo-mark">EW</span>{{ config('everwell.brand') }}</a>
        <nav class="nav">
            <a href="{{ route('services.index') }}">Services</a>
            <a href="{{ route('home') }}#how-it-works">How it works</a>
            <a href="{{ route('policies') }}">Policies</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <a href="{{ route('dashboard') }}">My bookings</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="link-button" type="submit">Log out</button></form>
                <a class="btn btn-sm" href="{{ route('bookings.create') }}">Book a session</a>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a class="btn btn-sm" href="{{ route('bookings.create') }}">Book a session</a>
            @endauth
        </nav>
    </div>
</header>

@yield('admin-bar')

<main>
    @if (session('status') || session('error') || $errors->any())
        <div class="container">
            @if (session('status'))<div class="alert alert-ok">{{ session('status') }}</div>@endif
            @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            @if ($errors->any())
                <div class="alert alert-error">Please fix the following:
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong style="color:#fff">{{ config('everwell.brand') }}</strong>
            <p>One-on-one tutoring, exam prep and study coaching for nursing students and nurses across the United States.</p>
            <p class="small">We teach and coach. We do not complete graded assignments, quizzes or exams for anyone.</p>
        </div>
        <div>
            <strong style="color:#fff">Explore</strong>
            <p><a href="{{ route('services.index') }}">All services</a><br><a href="{{ route('bookings.create') }}">Book a session</a><br><a href="{{ route('dashboard') }}">My bookings</a></p>
        </div>
        <div>
            <strong style="color:#fff">Help</strong>
            <p><a href="{{ route('policies') }}#integrity">Academic integrity</a><br><a href="{{ route('policies') }}#refunds">Refunds</a><br><a href="{{ route('policies') }}#privacy">Privacy</a><br><a href="mailto:{{ config('everwell.support_email') }}">{{ config('everwell.support_email') }}</a></p>
        </div>
    </div>
    <div class="container small" style="margin-top:1.5rem">&copy; {{ date('Y') }} {{ config('everwell.brand') }} &middot; {{ config('everwell.domain') }}</div>
</footer>
</body>
</html>

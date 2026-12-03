<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | @endif{{ config('everwell.brand') }}</title>
    <meta name="description" content="@yield('description', 'One-on-one tutoring and exam prep for U.S. nursing students and nurses: TEAS, HESI, NCLEX, RN-to-BSN, MSN, NP boards, DNP and specialty certifications.')">
    <meta name="theme-color" content="#0E7C7B">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta property="og:title" content="{{ config('everwell.brand') }}">
    <meta property="og:image" content="{{ asset('brand/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=3">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="logo" aria-label="{{ config('everwell.brand') }} home"><img src="{{ asset('brand/logo.svg') }}" alt="{{ config('everwell.brand') }}" width="184" height="42"></a>
        <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" onclick="const n=document.getElementById('site-nav');n.classList.toggle('open');this.setAttribute('aria-expanded',n.classList.contains('open'))"><span></span><span></span><span></span></button>
        <nav class="nav" id="site-nav">
            <a href="{{ route('services.index') }}">Subjects</a>
            <a href="{{ route('writing.index') }}">Writing support</a>
            <a href="{{ route('tutors.index') }}">Tutors</a>
            <a href="{{ route('home') }}#how-it-works">How it works</a>
            <a href="{{ route('home') }}#faq">FAQ</a>
            @auth
                @if (auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
                <a href="{{ route('dashboard') }}">My bookings</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="link-button" type="submit">Log out</button></form>
            @else
                <a href="{{ route('login') }}">Log in</a>
            @endauth
            <a class="btn btn-sm" href="{{ route('bookings.create') }}">Book a session</a>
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
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="footer-logo"><img src="{{ asset('brand/logo-light.svg') }}" alt="{{ config('everwell.brand') }}"></a>
                <p>One-on-one tutoring, exam prep and study coaching for nursing students and nurses across the United States.</p>
                <p class="small">We teach, coach and give feedback on your own work. We never write, complete or take graded assignments, quizzes or exams for anyone.</p>
            </div>
            <div>
                <h4>Subjects</h4>
                <ul>
                    <li><a href="{{ route('services.show', 'nclex-rn') }}">NCLEX-RN</a></li>
                    <li><a href="{{ route('services.show', 'ati-teas') }}">ATI TEAS</a></li>
                    <li><a href="{{ route('services.show', 'fnp') }}">FNP boards</a></li>
                    <li><a href="{{ route('services.index') }}">All 50 subjects</a></li>
                    <li><a href="{{ route('writing.index') }}">Draft feedback and APA review</a></li>
                </ul>
            </div>
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('tutors.index') }}">Our tutors</a></li>
                    <li><a href="{{ route('home') }}#how-it-works">How it works</a></li>
                    <li><a href="{{ route('bookings.create') }}">Book a session</a></li>
                    <li><a href="{{ route('dashboard') }}">My bookings</a></li>
                </ul>
            </div>
            <div>
                <h4>Help</h4>
                <ul>
                    <li><a href="{{ route('policies') }}#integrity">Academic integrity</a></li>
                    <li><a href="{{ route('policies') }}#refunds">Cancellations and refunds</a></li>
                    <li><a href="{{ route('policies') }}#privacy">Privacy</a></li>
                    <li><a href="mailto:{{ config('everwell.support_email') }}">{{ config('everwell.support_email') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ config('everwell.brand') }} &middot; {{ config('everwell.domain') }}</span>
            <span class="pay-badges">Secure payments by <span>Stripe</span><span>Visa</span><span>Mastercard</span><span>Amex</span></span>
        </div>
    </div>
</footer>
</body>
</html>

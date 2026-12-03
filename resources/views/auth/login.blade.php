@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<div class="narrow auth-wrap">
    <form method="POST" action="{{ route('login') }}" class="card auth-card">
        @csrf
        <img class="logo-mark" src="{{ asset('brand/mark.svg') }}" alt="" width="52" height="52">
        <h1 class="center" style="font-size:1.75rem">Welcome back</h1>
        <p class="muted center">Log in to book sessions and see your tutor's links.</p>
        <div class="form-row"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
        <div class="form-row"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
        <div class="form-row"><label class="check"><input type="checkbox" name="remember" value="1"> <span>Keep me logged in</span></label></div>
        <button class="btn btn-teal btn-block">Log in</button>
        <p class="muted small center" style="margin:1.25rem 0 0">New here? <a href="{{ route('register') }}">Create an account</a> to book.</p>
    </form>
</div>
@endsection

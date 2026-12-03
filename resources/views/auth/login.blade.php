@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<div class="narrow">
    <div class="page-head"><h1>Log in</h1></div>
    <form method="POST" action="{{ route('login') }}" class="card">
        @csrf
        <div class="form-row"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
        <div class="form-row"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
        <div class="form-row"><label class="check"><input type="checkbox" name="remember" value="1"> <span>Keep me logged in</span></label></div>
        <button class="btn" style="width:100%">Log in</button>
        <p class="muted small" style="text-align:center;margin:1rem 0 0">New here? <a href="{{ route('register') }}">Create an account</a> to book.</p>
    </form>
</div>
@endsection

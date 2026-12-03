@extends('layouts.app')
@section('title', 'Create account')

@section('content')
<div class="narrow">
    <div class="page-head"><h1>Create your account</h1><p class="muted">You'll use it to book sessions and see your tutor's meeting links.</p></div>
    <form method="POST" action="{{ route('register') }}" class="card">
        @csrf
        <div class="form-row"><label for="name">Full name</label><input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"></div>
        <div class="form-row"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div class="form-grid">
            <div class="form-row"><label for="phone">Phone <span class="muted">(optional)</span></label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"></div>
            <div class="form-row"><label for="timezone">Time zone</label>
                <select id="timezone" name="timezone" required>
                    @foreach (config('everwell.timezones') as $value => $label)
                        <option value="{{ $value }}" @selected(old('timezone', 'America/New_York') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-grid">
            <div class="form-row"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="new-password" minlength="8"></div>
            <div class="form-row"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
        </div>
        <button class="btn" style="width:100%">Create account</button>
        <p class="muted small" style="text-align:center;margin:1rem 0 0">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </form>
</div>
<script>
try { const tz = Intl.DateTimeFormat().resolvedOptions().timeZone; const s = document.getElementById('timezone');
  if (!{{ old('timezone') ? 'true' : 'false' }} && [...s.options].some(o => o.value === tz)) s.value = tz; } catch (e) {}
</script>
@endsection

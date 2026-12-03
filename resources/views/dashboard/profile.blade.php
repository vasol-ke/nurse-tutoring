@extends('layouts.app')
@section('title', 'Profile')

@section('content')
<div class="narrow">
    <div class="page-head"><h1>Profile</h1><p class="muted">{{ $user->email }}</p></div>
    <form method="POST" action="{{ route('profile.update') }}" class="card">
        @csrf @method('PUT')
        <div class="form-row"><label for="name">Full name</label><input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required></div>
        <div class="form-row"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}"></div>
        <div class="form-row"><label for="timezone">Time zone</label>
            <select id="timezone" name="timezone">
                @foreach (config('everwell.timezones') as $value => $label)
                    <option value="{{ $value }}" @selected(old('timezone', $user->timezone) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-teal">Save</button>
    </form>
</div>
@endsection

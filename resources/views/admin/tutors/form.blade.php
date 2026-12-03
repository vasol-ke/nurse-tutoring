@extends('layouts.admin')
@section('title', $tutor->exists ? 'Edit tutor' : 'Add tutor')

@section('content')
<div class="container" style="max-width:820px">
    <div class="page-head">
        <div class="breadcrumbs"><a href="{{ route('admin.tutors.index') }}">Tutors</a></div>
        <h1>{{ $tutor->exists ? 'Edit '.$tutor->name : 'Add a tutor' }}</h1>
    </div>
    <form method="POST" action="{{ $tutor->exists ? route('admin.tutors.update', $tutor) : route('admin.tutors.store') }}" class="card">
        @csrf
        @if ($tutor->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-row"><label for="name">Full name</label><input id="name" name="name" type="text" value="{{ old('name', $tutor->name) }}" required></div>
            <div class="form-row"><label for="credentials">Credentials</label><input id="credentials" name="credentials" type="text" value="{{ old('credentials', $tutor->credentials) }}" placeholder="MSN, RN, FNP-BC"></div>
        </div>
        <div class="form-row"><label for="headline">Headline</label><input id="headline" name="headline" type="text" value="{{ old('headline', $tutor->headline) }}" maxlength="160" placeholder="Family NP who loves making pharmacology click"></div>
        <div class="form-row"><label for="bio">Bio</label><textarea id="bio" name="bio" maxlength="3000">{{ old('bio', $tutor->bio) }}</textarea></div>
        <div class="form-grid">
            <div class="form-row"><label for="years_experience">Years in practice</label><input id="years_experience" name="years_experience" type="number" min="0" max="60" value="{{ old('years_experience', $tutor->years_experience) }}"></div>
            <div class="form-row"><label for="sort_order">Display order</label><input id="sort_order" name="sort_order" type="number" min="0" max="999" value="{{ old('sort_order', $tutor->sort_order ?? 0) }}"></div>
        </div>
        <div class="form-row"><label for="specialties">Specialties</label><input id="specialties" name="specialties" type="text" value="{{ old('specialties', $tutor->specialties) }}" placeholder="NCLEX-RN, FNP, PMHNP">
            <div class="hint">Comma separated subject codes, exactly as on the Services page. The tutor shows on those subject pages.</div></div>
        <div class="form-row"><label for="photo_url">Photo URL <span class="muted">(optional)</span></label><input id="photo_url" name="photo_url" type="url" value="{{ old('photo_url', $tutor->photo_url) }}" placeholder="https://..."></div>
        <div class="form-row"><label class="check"><input type="checkbox" name="license_verified" value="1" @checked(old('license_verified', $tutor->license_verified))> <span>License verified (I've checked this tutor's license on Nursys or the state board)</span></label></div>
        <div class="form-row"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tutor->is_active))> <span>Show on the website</span></label></div>
        <div class="inline-form">
            <button class="btn btn-teal">Save tutor</button>
            <a class="btn btn-ghost" href="{{ route('admin.tutors.index') }}">Cancel</a>
        </div>
    </form>
    @if ($tutor->exists)
        <form method="POST" action="{{ route('admin.tutors.destroy', $tutor) }}" style="margin-top:1rem" onsubmit="return confirm('Remove this tutor? Their past bookings are kept.')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Remove tutor</button>
        </form>
    @endif
</div>
@endsection

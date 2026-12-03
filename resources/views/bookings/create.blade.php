@extends('layouts.app')
@section('title', 'Book a session')

@section('content')
@php
    $user = auth()->user();
    $tz = old('timezone', $user->timezone);
    $selectedId = old('service_id', $selected?->id);
@endphp
<div class="container">
    <div class="page-head">
        <h1>Book a tutoring session</h1>
        <p class="muted">Pick a subject and time. You'll pay securely on the next page.</p>
    </div>

    <form method="POST" action="{{ route('bookings.store') }}" id="booking-form" class="layout-2">
        @csrf
        <div class="card">
            <div class="form-row">
                <label for="service_id">Subject</label>
                <select id="service_id" name="service_id" required>
                    <option value="">Choose an exam, program or certification</option>
                    @foreach ($services->groupBy(fn ($s) => $s->category->name) as $categoryName => $group)
                        <optgroup label="{{ $categoryName }}">
                            @foreach ($group as $service)
                                <option value="{{ $service->id }}" data-rate="{{ $service->effectiveRateCents() }}" data-code="{{ $service->code }}" @selected($selectedId == $service->id)>
                                    {{ $service->code }} - {{ $service->name }} ({{ \App\Support\Money::format($service->effectiveRateCents()) }}/hr)
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('service_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-grid">
                <div class="form-row">
                    <label for="session_type">Type of help</label>
                    <select id="session_type" name="session_type" required>
                        @foreach (config('everwell.session_types') as $value => $label)
                            <option value="{{ $value }}" @selected(old('session_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <label for="hours">Length</label>
                    <select id="hours" name="hours" required>
                        @foreach (range(config('everwell.booking.min_hours'), config('everwell.booking.max_hours')) as $h)
                            <option value="{{ $h }}" @selected((int) old('hours', 1) === $h)>{{ $h }} hour{{ $h > 1 ? 's' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-row">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="{{ old('date') }}" min="{{ $minDate }}" max="{{ $maxDate }}" required>
                    @error('date')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label for="time">Start time</label>
                    <select id="time" name="time" required>
                        @foreach ($slotTimes as $t)
                            <option value="{{ $t }}" @selected(old('time') === $t)>{{ \Illuminate\Support\Carbon::createFromFormat('H:i', $t)->format('g:i A') }}</option>
                        @endforeach
                    </select>
                    @error('time')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label for="timezone">Your time zone</label>
                    <select id="timezone" name="timezone" required>
                        @foreach (config('everwell.timezones') as $value => $label)
                            <option value="{{ $value }}" @selected($tz === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <p class="hint" style="margin-top:-.5rem">Book at least {{ config('everwell.booking.lead_time_hours') }} hours ahead.</p>

            <div class="form-row">
                <label for="topic">What do you want to work on?</label>
                <input type="text" id="topic" name="topic" value="{{ old('topic') }}" maxlength="200" required placeholder="e.g. NCLEX pharmacology and priority questions">
                @error('topic')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-row">
                <label for="notes">Anything else your tutor should know? <span class="muted">(optional)</span></label>
                <textarea id="notes" name="notes" maxlength="2000" placeholder="Course name, exam date, practice scores, weak areas">{{ old('notes') }}</textarea>
            </div>

            <div class="form-row">
                <label class="check">
                    <input type="checkbox" name="integrity" value="1" @checked(old('integrity')) required>
                    <span>I understand {{ config('everwell.brand') }} provides tutoring and coaching only, and will not complete graded assignments, quizzes or exams for me. I have read the <a href="{{ route('policies') }}#integrity" target="_blank">academic integrity</a> and <a href="{{ route('policies') }}#refunds" target="_blank">refund</a> policies.</span>
                </label>
                @error('integrity')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <aside class="card summary">
            <h3>Summary</h3>
            <dl>
                <dt>Subject</dt><dd id="sum-code">&mdash;</dd>
                <dt>Rate</dt><dd id="sum-rate">&mdash;</dd>
                <dt>Hours</dt><dd id="sum-hours">1</dd>
            </dl>
            <div class="total"><span>Total</span><strong id="sum-total">&mdash;</strong></div>
            <button type="submit" class="btn" style="width:100%;margin-top:1rem">Continue to secure payment</button>
            <p class="hint" style="text-align:center">Payments by Stripe. Prices in USD.</p>
        </aside>
    </form>
</div>

<script>
(function () {
    const form = document.getElementById('booking-form');
    const service = form.service_id, hours = form.hours;
    const money = c => '$' + (c / 100).toFixed(c % 100 ? 2 : 0);
    function update() {
        const opt = service.selectedOptions[0];
        const rate = opt && opt.dataset.rate ? parseInt(opt.dataset.rate, 10) : null;
        const h = parseInt(hours.value, 10);
        document.getElementById('sum-code').textContent = rate ? opt.dataset.code : '—';
        document.getElementById('sum-rate').textContent = rate ? money(rate) + '/hr' : '—';
        document.getElementById('sum-hours').textContent = h;
        document.getElementById('sum-total').textContent = rate ? money(rate * h) : '—';
    }
    service.addEventListener('change', update);
    hours.addEventListener('change', update);
    update();
})();
</script>
@endsection

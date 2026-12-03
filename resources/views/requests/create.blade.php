@extends('layouts.app')
@section('title', 'Request feedback')

@php use App\Support\Money; $up = config('everwell.uploads'); $accept = collect($up['mimes'])->map(fn ($m) => '.'.$m)->join(','); @endphp

@section('content')
<div class="container">
    <div class="page-head">
        <div class="eyebrow">Writing and assignment support</div>
        <h1>Request feedback on your work</h1>
        <p class="lead">Upload your own draft or assignment brief. You'll see the price before you pay.</p>
    </div>

    <form method="POST" action="{{ route('requests.store') }}" enctype="multipart/form-data" id="req-form" class="layout-2">
        @csrf
        <div class="card">
            <div class="form-section">
                <h3><span class="n">1</span> Choose a service</h3>
                <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.75rem">
                    @foreach ($types as $key => $type)
                        <label class="card" style="cursor:pointer;padding:1rem;margin:0;font-weight:500;display:block" for="t-{{ $key }}">
                            <input type="radio" name="support_type" id="t-{{ $key }}" value="{{ $key }}" data-pricing="{{ $type['pricing'] }}" data-rate="{{ $type['rate_cents'] }}" data-needs="{{ $type['needs'] }}" @checked($selectedType === $key) style="accent-color:var(--teal)">
                            <strong style="display:block;margin-top:.35rem">{{ $type['label'] }}</strong>
                            <span class="muted small">{{ $pricing->describe($key) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('support_type')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-section">
                <h3><span class="n">2</span> Upload your files</h3>
                <div class="form-row" id="draft-row">
                    <label for="drafts">Your draft <span class="muted" id="draft-opt">(required)</span></label>
                    <input type="file" id="drafts" name="drafts[]" multiple accept="{{ $accept }}">
                    <div class="hint">The paper, care plan, outline or project you wrote. Up to {{ $up['max_files'] }} files, {{ $up['max_kb'] / 1024 }} MB each.</div>
                    @error('drafts')<div class="field-error">{{ $message }}</div>@enderror
                    @error('drafts.*')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <label for="briefs">Assignment brief or rubric <span class="muted" id="brief-opt">(recommended)</span></label>
                    <input type="file" id="briefs" name="briefs[]" multiple accept="{{ $accept }}">
                    <div class="hint">So your tutor can check your work against what your instructor asked for.</div>
                    @error('briefs')<div class="field-error">{{ $message }}</div>@enderror
                    @error('briefs.*')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-section">
                <h3><span class="n">3</span> Tell us about it</h3>
                <div class="form-row"><label for="title">Assignment title</label><input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="200" required placeholder="e.g. Evidence-based practice paper on fall prevention"></div>
                <div class="form-grid">
                    <div class="form-row"><label for="service_id">Program or exam <span class="muted">(optional)</span></label>
                        <select id="service_id" name="service_id"><option value="">Not specific</option>
                            @foreach ($services->groupBy(fn ($s) => $s->category->name) as $cat => $group)
                                <optgroup label="{{ $cat }}">@foreach ($group as $s)<option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>{{ $s->code }}</option>@endforeach</optgroup>
                            @endforeach
                        </select></div>
                    <div class="form-row"><label for="course">Course <span class="muted">(optional)</span></label><input id="course" name="course" type="text" value="{{ old('course') }}" maxlength="120" placeholder="e.g. NUR 340 Research"></div>
                </div>
                <div class="form-grid">
                    <div class="form-row" id="words-row"><label for="word_count">Word count</label><input id="word_count" name="word_count" type="number" min="0" max="{{ $up['max_words'] }}" value="{{ old('word_count') }}" placeholder="e.g. 1800"></div>
                    <div class="form-row"><label for="citation_style">Citation style</label>
                        <select id="citation_style" name="citation_style">@foreach (config('everwell.citation_styles') as $c)<option @selected(old('citation_style', 'APA 7') === $c)>{{ $c }}</option>@endforeach</select></div>
                    <div class="form-row"><label for="turnaround">Turnaround</label>
                        <select id="turnaround" name="turnaround">@foreach (config('everwell.turnarounds') as $key => $t)<option value="{{ $key }}" data-mult="{{ $t['multiplier'] }}" @selected(old('turnaround', 'standard') === $key)>{{ $t['label'] }}{{ $t['multiplier'] > 1 ? ' +'.(int) round(($t['multiplier'] - 1) * 100).'%' : '' }}</option>@endforeach</select></div>
                </div>
                <div class="form-row"><label for="questions">What would you like feedback on?</label>
                    <textarea id="questions" name="questions" maxlength="3000" required placeholder="e.g. Is my argument clear? Am I using enough evidence in section 2? Are my in-text citations right?">{{ old('questions') }}</textarea>
                    @error('questions')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="form-row" style="max-width:260px"><label for="due_date">When is it due to your instructor? <span class="muted">(optional)</span></label><input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}" min="{{ now()->toDateString() }}"></div>
                <div class="form-row">
                    <label class="check">
                        <input type="checkbox" name="integrity" value="1" @checked(old('integrity')) required>
                        <span>I confirm the work I upload is my own. I understand {{ config('everwell.brand') }} gives feedback and guidance only and will not write, rewrite or complete any work for me to submit. I have read the <a href="{{ route('policies') }}#integrity" target="_blank">academic integrity</a> and <a href="{{ route('policies') }}#refunds" target="_blank">refund</a> policies.</span>
                    </label>
                    @error('integrity')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <aside class="card summary">
            <h3>Your quote</h3>
            <dl>
                <dt>Service</dt><dd id="q-type">&mdash;</dd>
                <dt>Pricing</dt><dd id="q-basis">&mdash;</dd>
                <dt>Turnaround</dt><dd id="q-speed">&mdash;</dd>
            </dl>
            <div class="total"><span>Total</span><strong id="q-total">&mdash;</strong></div>
            <button type="submit" class="btn btn-block" style="margin-top:1.25rem">Continue to secure payment</button>
            <ul class="assure">
                <li>Files stored privately, seen only by our team</li>
                <li>Feedback and guidance, never written work</li>
                <li>Follow-up questions for 7 days</li>
            </ul>
        </aside>
    </form>
</div>

<script>
(function () {
    const f = document.getElementById('req-form');
    const money = c => '$' + (c / 100).toFixed(c % 100 ? 2 : 0);
    function update() {
        const t = f.querySelector('input[name=support_type]:checked');
        const speed = f.turnaround.selectedOptions[0];
        if (!t) return;
        const per = t.dataset.pricing === 'per_1000', words = parseInt(f.word_count.value || '0', 10);
        const units = Math.max(1, Math.ceil(words / 1000));
        const base = per ? parseInt(t.dataset.rate, 10) * units : parseInt(t.dataset.rate, 10);
        const total = Math.round(base * parseFloat(speed.dataset.mult) / 100) * 100;
        document.getElementById('q-type').textContent = t.nextElementSibling.textContent;
        document.getElementById('q-basis').textContent = per ? (words ? units + ' × ' + money(parseInt(t.dataset.rate, 10)) + ' per 1,000 words' : 'Enter word count') : 'Flat fee';
        document.getElementById('q-speed').textContent = speed.textContent.replace(/ \+\d+%/, '');
        document.getElementById('q-total').textContent = per && !words ? '—' : money(total);
        document.getElementById('words-row').style.display = per ? '' : 'none';
        document.getElementById('draft-opt').textContent = t.dataset.needs === 'draft' ? '(required)' : '(optional)';
        document.getElementById('brief-opt').textContent = t.dataset.needs === 'brief' ? '(required if no draft)' : '(recommended)';
    }
    f.addEventListener('change', update); f.addEventListener('input', update); update();
})();
</script>
@endsection

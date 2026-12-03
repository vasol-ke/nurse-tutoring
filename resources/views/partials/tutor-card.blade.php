<div class="card tutor-card">
    <div class="tc-head">
        <div class="avatar">@if ($tutor->photo_url)<img src="{{ $tutor->photo_url }}" alt="{{ $tutor->name }}">@else{{ $tutor->initials() }}@endif</div>
        <div>
            <h3 style="margin:0">{{ $tutor->name }}</h3>
            @if ($tutor->credentials)<div class="small" style="font-weight:700;color:var(--teal-deep)">{{ $tutor->credentials }}</div>@endif
            @if ($tutor->license_verified)<span class="verified">@include('partials.icon', ['name' => 'check-circle']) License verified</span>@endif
        </div>
    </div>
    @if ($tutor->headline)<p style="font-weight:600;margin-bottom:.4rem">{{ $tutor->headline }}</p>@endif
    @if ($tutor->bio)<p class="muted small" style="margin:0">{{ \Illuminate\Support\Str::limit($tutor->bio, $bioLimit ?? 180) }}</p>@endif
    <div class="chips">
        @if ($tutor->years_experience)<span class="chip" style="background:var(--coral-50);color:var(--coral-dark)">{{ $tutor->years_experience }}+ yrs in practice</span>@endif
        @foreach (array_slice($tutor->specialtyList(), 0, 5) as $s)<span class="chip">{{ $s }}</span>@endforeach
    </div>
    @if (($tutor->reviews_count ?? 0) > 0)
        <div style="margin-top:.85rem">@include('partials.stars', ['rating' => $tutor->reviews_avg_rating, 'count' => $tutor->reviews_count])</div>
    @endif
</div>

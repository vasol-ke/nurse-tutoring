<a class="card service-card" href="{{ route('services.show', $service) }}">
    <div class="sc-top">
        <span class="code-pill">{{ $service->code }}</span>
        @if (($service->reviews_count ?? 0) > 0)
            @include('partials.stars', ['rating' => $service->reviews_avg_rating, 'count' => $service->reviews_count])
        @endif
    </div>
    <h3>{{ $service->name }}</h3>
    <p class="muted small" style="margin:0">{{ $service->description }}</p>
    <div class="sc-foot">
        <span class="price">{{ \App\Support\Money::format($service->effectiveRateCents()) }} <small>/ hour</small></span>
        <span class="arrow">Details &rarr;</span>
    </div>
</a>

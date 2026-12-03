<a class="card" href="{{ route('services.show', $service) }}">
    <div class="card-code">{{ $service->code }}</div>
    <h3>{{ $service->name }}</h3>
    <p class="muted small" style="margin:0">{{ $service->description }}</p>
    <div class="card-foot">
        <span class="price">{{ \App\Support\Money::format($service->effectiveRateCents()) }}/hr</span>
        <span>View &rarr;</span>
    </div>
</a>

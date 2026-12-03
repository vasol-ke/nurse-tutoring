<figure class="card review-card" style="margin:0">
    @include('partials.stars', ['rating' => $review->rating])
    @if ($review->comment)<blockquote>&ldquo;{{ $review->comment }}&rdquo;</blockquote>@endif
    <figcaption class="who"><strong>{{ $review->authorName() }}</strong> &middot; {{ $review->service->code }} &middot; {{ $review->created_at->format('M Y') }}</figcaption>
</figure>

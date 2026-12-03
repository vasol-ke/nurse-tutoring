@extends('layouts.admin')
@section('title', 'Reviews')

@section('content')
<div class="container">
    <div class="page-head"><h1>Reviews</h1><p class="muted">Clients can review a session once you mark it Completed. New reviews stay hidden until you publish them.</p></div>
    @if ($reviews->isEmpty())
        <div class="card"><p style="margin:0">No reviews yet.</p></div>
    @else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Rating</th><th>Comment</th><th>Client</th><th>Subject / tutor</th><th>Booking</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($reviews as $review)
                <tr>
                    <td>@include('partials.stars', ['rating' => $review->rating])</td>
                    <td style="max-width:360px">{{ $review->comment ?: '—' }}</td>
                    <td>{{ $review->user->name }}<br><span class="muted small">shown as {{ $review->authorName() }}</span></td>
                    <td>{{ $review->service->code }}<br><span class="muted small">{{ $review->tutor?->name ?? 'No tutor' }}</span></td>
                    <td><a href="{{ route('admin.bookings.show', $review->booking) }}">{{ $review->booking->reference }}</a></td>
                    <td>{!! $review->is_published ? '<span class="tag tag-confirmed">Published</span>' : '<span class="tag tag-pending_payment">Hidden</span>' !!}</td>
                    <td>
                        <div class="inline-form">
                            <form method="POST" action="{{ route('admin.reviews.update', $review) }}">@csrf @method('PUT')
                                <input type="hidden" name="is_published" value="{{ $review->is_published ? 0 : 1 }}">
                                <button class="btn btn-sm {{ $review->is_published ? 'btn-ghost' : 'btn-teal' }}">{{ $review->is_published ? 'Hide' : 'Publish' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        @if ($reviews->previousPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $reviews->previousPageUrl() }}">&larr; Newer</a>@endif
        @if ($reviews->nextPageUrl())<a class="btn btn-sm btn-ghost" href="{{ $reviews->nextPageUrl() }}">Older &rarr;</a>@endif
    </div>
    @endif
</div>
@endsection

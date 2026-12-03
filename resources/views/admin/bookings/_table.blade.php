@if ($bookings->isEmpty())
    <div class="card"><p style="margin:0" class="muted">{{ $empty ?? 'No bookings found.' }}</p></div>
@else
<div class="table-wrap">
    <table>
        <thead><tr><th>Reference</th><th>Client</th><th>Subject</th><th>Starts (ET)</th><th>Hours</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($bookings as $booking)
            <tr>
                <td><a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->reference }}</a></td>
                <td>{{ $booking->user->name }}<br><span class="muted small">{{ $booking->user->email }}</span></td>
                <td><strong>{{ $booking->service->code }}</strong><br><span class="muted small">{{ \Illuminate\Support\Str::limit($booking->topic, 40) }}</span></td>
                <td>{{ $booking->scheduled_at->copy()->setTimezone('America/New_York')->format('D M j, g:i A') }}</td>
                <td>{{ $booking->hours }}</td>
                <td>{{ \App\Support\Money::format($booking->amount_cents, $booking->currency) }}</td>
                <td>@include('partials.status')</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

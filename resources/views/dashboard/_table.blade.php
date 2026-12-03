<div class="table-wrap">
    <table>
        <thead><tr><th>Reference</th><th>Subject</th><th>When</th><th>Hours</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->reference }}</td>
                <td><strong>{{ $booking->service->code }}</strong><br><span class="muted small">{{ $booking->topic }}</span></td>
                <td>{{ $booking->localStart()->format('D, M j, g:i A T') }}</td>
                <td>{{ $booking->hours }}</td>
                <td>{{ \App\Support\Money::format($booking->amount_cents, $booking->currency) }}</td>
                <td>@include('partials.status')</td>
                <td><a class="btn btn-sm btn-ghost" href="{{ route('bookings.show', $booking) }}">{{ $booking->status === 'pending_payment' ? 'Pay' : 'View' }}</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

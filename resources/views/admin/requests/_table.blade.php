@if ($requests->isEmpty())
    <div class="card"><p class="muted" style="margin:0">{{ $empty ?? 'No requests found.' }}</p></div>
@else
<div class="table-wrap">
    <table>
        <thead><tr><th>Reference</th><th>Client</th><th>Service</th><th>Title</th><th>Due back (ET)</th><th>Tutor</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($requests as $r)
            <tr>
                <td><a href="{{ route('admin.requests.show', $r) }}">{{ $r->reference }}</a></td>
                <td>{{ $r->user->name }}<br><span class="muted small">{{ $r->user->email }}</span></td>
                <td>{{ $r->typeLabel() }}<br><span class="muted small">{{ $r->turnaroundLabel() }}{{ $r->word_count ? ' · '.number_format($r->word_count).' words' : '' }}</span></td>
                <td>{{ \Illuminate\Support\Str::limit($r->title, 40) }}</td>
                <td @class(['field-error' => $r->due_back_at?->isPast() && $r->status !== 'delivered'])>{{ $r->due_back_at?->copy()->setTimezone('America/New_York')->format('D M j, g:i A') ?? '—' }}</td>
                <td>{{ $r->tutor?->name ?? '—' }}</td>
                <td><span class="tag tag-{{ $r->statusClass() }}">{{ $r->statusLabel() }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

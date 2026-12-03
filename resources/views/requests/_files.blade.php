@if ($files->isEmpty())
    <span class="muted">None</span>
@else
    <ul style="list-style:none;padding:0;margin:.25rem 0 0">
        @foreach ($files as $doc)
            <li style="display:flex;gap:.6rem;align-items:center;padding:.35rem 0">
                <span style="width:20px;color:var(--teal)">@include('partials.icon', ['name' => 'clipboard', 'size' => 20])</span>
                <a href="{{ route('documents.download', $doc) }}">{{ $doc->original_name }}</a>
                <span class="muted small">{{ $doc->roleLabel() }} &middot; {{ $doc->humanSize() }}</span>
            </li>
        @endforeach
    </ul>
@endif

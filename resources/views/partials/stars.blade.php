@php $r = (float) $rating; $full = (int) round($r); @endphp
<span class="stars" title="{{ number_format($r, 1) }} out of 5">
    <span class="s">@for ($i = 1; $i <= 5; $i++)<span @class(['off' => $i > $full])>★</span>@endfor</span>
    @isset($count)<span>{{ number_format($r, 1) }} <span class="muted">({{ $count }})</span></span>@endisset
</span>

@extends('layouts.admin')
@section('title', 'Services and pricing')

@section('content')
<div class="container">
    <div class="page-head">
        <h1>Services and pricing</h1>
        <p class="muted">Tier rates: {{ collect(config('everwell.tiers'))->map(fn ($t) => $t['label'].' '.\App\Support\Money::format($t['rate_cents']).'/hr')->join(', ') }}.
            Change tier rates in <code>.env</code>; set a custom rate here to override one service.</p>
    </div>
    @foreach ($categories as $category)
        <h2 class="section" style="padding-top:1rem">{{ $category->name }}</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Code</th><th>Name</th><th>Current rate</th><th>Tier / custom rate / active</th></tr></thead>
                <tbody>
                @foreach ($category->services as $service)
                    <tr>
                        <td><strong>{{ $service->code }}</strong></td>
                        <td>{{ $service->name }}</td>
                        <td>{{ \App\Support\Money::format($service->effectiveRateCents()) }}/hr</td>
                        <td>
                            <form method="POST" action="{{ route('admin.services.update', $service) }}" class="inline-form">
                                @csrf @method('PUT')
                                <select name="tier" aria-label="Tier">
                                    @foreach (config('everwell.tiers') as $key => $tier)
                                        <option value="{{ $key }}" @selected($service->tier === $key)>{{ $tier['label'] }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="hourly_rate" step="0.01" min="1" style="width:110px" placeholder="Custom $" value="{{ $service->hourly_rate_cents ? number_format($service->hourly_rate_cents / 100, 2, '.', '') : '' }}" aria-label="Custom hourly rate">
                                <label class="check" style="margin:0"><input type="checkbox" name="is_active" value="1" @checked($service->is_active)> <span>Active</span></label>
                                <button class="btn btn-sm btn-ghost">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>
@endsection

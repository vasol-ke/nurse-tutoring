<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->with('services')->get();

        return view('admin.services.index', compact('categories'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'tier' => ['required', Rule::in(array_keys(config('everwell.tiers')))],
            'hourly_rate' => ['nullable', 'numeric', 'min:1', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $service->update([
            'tier' => $data['tier'],
            'hourly_rate_cents' => isset($data['hourly_rate']) ? (int) round($data['hourly_rate'] * 100) : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', "{$service->code} updated.");
    }
}

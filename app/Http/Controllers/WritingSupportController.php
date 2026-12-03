<?php

namespace App\Http\Controllers;

use App\Services\DocumentPricing;

class WritingSupportController extends Controller
{
    public function index(DocumentPricing $pricing)
    {
        $types = collect(config('everwell.support_types'))
            ->map(fn ($t, $key) => $t + ['key' => $key, 'price' => $pricing->describe($key)]);

        return view('writing.index', compact('types'));
    }
}

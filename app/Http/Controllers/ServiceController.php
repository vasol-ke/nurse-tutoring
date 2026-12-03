<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $categories = Category::orderBy('sort_order')
            ->with(['services' => function ($query) use ($search) {
                $query->active()->withAvg('reviews', 'rating')->withCount('reviews');
                if ($search !== '') {
                    $query->where(fn ($q) => $q
                        ->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%"));
                }
            }])
            ->get()
            ->filter(fn ($category) => $category->services->isNotEmpty());

        return view('services.index', compact('categories', 'search'));
    }

    public function show(Service $service)
    {
        abort_unless($service->is_active, 404);
        $service->load('category')->loadAvg('reviews', 'rating')->loadCount('reviews');
        $reviews = $service->reviews()->with('user')->latest()->limit(6)->get();
        $tutors = \App\Models\Tutor::active()->get()
            ->filter(fn ($t) => in_array(strtolower($service->code), array_map('strtolower', $t->specialtyList()), true))
            ->take(3);

        $related = Service::active()
            ->where('category_id', $service->category_id)
            ->whereKeyNot($service->id)
            ->orderBy('sort_order')
            ->limit(3)
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->get();

        return view('services.show', compact('service', 'related', 'reviews', 'tutors'));
    }
}

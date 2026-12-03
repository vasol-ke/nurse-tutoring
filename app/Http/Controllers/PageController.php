<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Review;
use App\Models\Service;
use App\Models\Tutor;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::orderBy('sort_order')
            ->with(['services' => fn ($q) => $q->active()])
            ->get();

        $featured = Service::active()
            ->whereIn('code', ['NCLEX-RN', 'ATI TEAS', 'FNP', 'RN-to-BSN', 'DNP', 'CCRN'])
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->get();

        $tutors = Tutor::active()->limit(3)->get();
        $reviews = Review::published()->with('user', 'service')->whereNotNull('comment')->latest()->limit(3)->get();
        $rating = [
            'average' => round((float) Review::published()->avg('rating'), 1),
            'count' => Review::published()->count(),
        ];

        return view('pages.home', compact('categories', 'featured', 'tutors', 'reviews', 'rating'));
    }

    public function policies()
    {
        return view('pages.policies');
    }
}

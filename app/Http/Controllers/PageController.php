<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::orderBy('sort_order')
            ->with(['services' => fn ($q) => $q->active()])
            ->get();

        $featured = Service::active()
            ->whereIn('code', ['NCLEX-RN', 'ATI TEAS', 'FNP', 'RN-to-BSN', 'DNP', 'CCRN'])
            ->get();

        return view('pages.home', compact('categories', 'featured'));
    }

    public function policies()
    {
        return view('pages.policies');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Tutor;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = Tutor::active()->withAvg('reviews', 'rating')->withCount('reviews')->get();

        return view('tutors.index', compact('tutors'));
    }
}

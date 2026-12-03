<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 404);
        abort_unless($booking->canBeReviewed(), 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1500'],
        ]);

        $booking->review()->create([
            'user_id' => $booking->user_id,
            'service_id' => $booking->service_id,
            'tutor_id' => $booking->tutor_id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_published' => false,
        ]);

        return back()->with('status', 'Thanks for your review! It will appear on the site once our team has checked it.');
    }
}

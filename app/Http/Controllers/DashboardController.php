<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('service')->latest('scheduled_at')->get();

        $upcoming = $bookings->filter(fn (Booking $b) => $b->scheduled_at->isFuture()
            && in_array($b->status, Booking::ACTIVE_STATUSES, true))->sortBy('scheduled_at');
        $past = $bookings->diff($upcoming);

        $requests = $request->user()->documentRequests()->latest()->get();

        return view('dashboard.index', compact('upcoming', 'past', 'requests'));
    }

    public function profile(Request $request)
    {
        return view('dashboard.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:32'],
            'timezone' => ['required', Rule::in(array_keys(config('everwell.timezones')))],
        ]);

        $request->user()->update($data);

        return back()->with('status', 'Profile updated.');
    }
}

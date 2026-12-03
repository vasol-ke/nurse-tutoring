<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $paidStatuses = [Booking::STATUS_PAID, Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED];

        $stats = [
            'revenue_month' => Booking::whereIn('status', $paidStatuses)->where('paid_at', '>=', now()->startOfMonth())->sum('amount_cents'),
            'revenue_total' => Booking::whereIn('status', $paidStatuses)->sum('amount_cents'),
            'needs_tutor' => Booking::where('status', Booking::STATUS_PAID)->count(),
            'upcoming' => Booking::whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_CONFIRMED])->where('scheduled_at', '>=', now())->count(),
            'clients' => User::where('is_admin', false)->count(),
        ];

        $needsAction = Booking::with('user', 'service')
            ->where('status', Booking::STATUS_PAID)
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        $nextSessions = Booking::with('user', 'service')
            ->where('status', Booking::STATUS_CONFIRMED)
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'needsAction', 'nextSessions'));
    }
}

<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Carbon;

class BookingSlots
{
    /** @return array<int, string> start times offered, e.g. "08:00" */
    public function slotTimes(): array
    {
        $config = config('everwell.booking');

        return array_map(
            fn (int $hour) => sprintf('%02d:00', $hour),
            range($config['first_slot_hour'], $config['last_slot_hour']),
        );
    }

    public function earliestDate(string $timezone): Carbon
    {
        return now()->addHours(config('everwell.booking.lead_time_hours'))->setTimezone($timezone)->startOfDay();
    }

    public function latestDate(string $timezone): Carbon
    {
        return now()->addDays(config('everwell.booking.max_days_ahead'))->setTimezone($timezone)->startOfDay();
    }

    public function withinWindow(Carbon $startUtc): bool
    {
        $config = config('everwell.booking');

        return $startUtc->greaterThanOrEqualTo(now()->addHours($config['lead_time_hours']))
            && $startUtc->lessThanOrEqualTo(now()->addDays($config['max_days_ahead']));
    }

    /**
     * True when every hour of the requested session still has a free tutor.
     * Call inside a transaction so the row lock holds until the insert.
     */
    public function hasCapacity(Carbon $startUtc, int $hours): bool
    {
        $capacity = config('everwell.booking.slot_capacity');
        $end = $startUtc->copy()->addHours($hours);
        $maxHours = config('everwell.booking.max_hours');

        $overlapping = Booking::whereIn('status', Booking::ACTIVE_STATUSES)
            ->where('scheduled_at', '<', $end)
            ->where('scheduled_at', '>', $startUtc->copy()->subHours($maxHours))
            ->lockForUpdate()
            ->get(['scheduled_at', 'hours']);

        for ($hour = 0; $hour < $hours; $hour++) {
            $slotStart = $startUtc->copy()->addHours($hour);
            $inUse = $overlapping->filter(fn (Booking $b) => $b->scheduled_at->lessThanOrEqualTo($slotStart)
                && $b->scheduled_at->copy()->addHours($b->hours)->greaterThan($slotStart))->count();

            if ($inUse >= $capacity) {
                return false;
            }
        }

        return true;
    }
}

<?php

namespace App\Listeners;

use App\Events\BookingPaid;
use App\Notifications\BookingPaidAdminNotification;
use App\Notifications\BookingPaidClientNotification;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class SendBookingPaidNotifications
{
    public function handle(BookingPaid $event): void
    {
        $booking = $event->booking->loadMissing('user', 'service');

        $booking->user->notify(new BookingPaidClientNotification($booking));

        $admins = User::where('is_admin', true)->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new BookingPaidAdminNotification($booking));
        } else {
            Notification::route('mail', config('everwell.admin_email'))
                ->notify(new BookingPaidAdminNotification($booking));
        }
    }
}

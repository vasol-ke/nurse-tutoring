<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingPaidAdminNotification extends Notification
{
    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $b = $this->booking;

        return (new MailMessage)
            ->subject("New paid booking {$b->reference}: {$b->service->code}")
            ->line("{$b->user->name} ({$b->user->email}) paid ".Money::format($b->amount_cents, $b->currency).'.')
            ->line("{$b->service->code}, {$b->sessionTypeLabel()}, {$b->hours}h")
            ->line('Starts '.$b->scheduled_at->copy()->setTimezone($b->timezone)->format('D M j, g:i A T'))
            ->line("Topic: {$b->topic}")
            ->action('Open in admin', route('admin.bookings.show', $b));
    }
}

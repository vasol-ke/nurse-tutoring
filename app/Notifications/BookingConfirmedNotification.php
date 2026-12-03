<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmedNotification extends Notification
{
    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $b = $this->booking;
        $mail = (new MailMessage)
            ->subject("Your {$b->service->code} session is confirmed")
            ->greeting("Hi {$b->user->name},")
            ->line('Your tutor is confirmed for '.$b->localStart()->format('l, F j \a\t g:i A T').'.');

        if ($b->meeting_link) {
            $mail->line('Join here when it is time:')->action('Join session', $b->meeting_link);
        }

        return $mail->line('Reply to this email if you need to reschedule.');
    }
}

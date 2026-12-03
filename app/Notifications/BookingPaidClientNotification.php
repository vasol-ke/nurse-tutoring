<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingPaidClientNotification extends Notification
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
            ->subject("Booking {$b->reference} confirmed: {$b->service->code} tutoring")
            ->greeting("Hi {$b->user->name},")
            ->line("Thanks for booking with ".config('everwell.brand').'. Your payment of '.Money::format($b->amount_cents, $b->currency).' was received.')
            ->line("Session: {$b->service->code}, ".$b->sessionTypeLabel())
            ->line('When: '.$b->localStart()->format('l, F j, Y \a\t g:i A T')." ({$b->hours} hour".($b->hours > 1 ? 's' : '').')')
            ->line('We will match you with a tutor and email your meeting link before the session.')
            ->action('View booking', route('bookings.show', $b));
    }
}

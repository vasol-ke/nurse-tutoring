<?php

namespace App\Notifications;

use App\Models\DocumentRequest;
use App\Support\Money;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DocumentRequestPaidNotification extends Notification
{
    public function __construct(public DocumentRequest $request, public bool $forAdmin) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $r = $this->request;
        $due = $r->due_back_at?->setTimezone($r->user->timezone)->format('l, F j \a\t g:i A T');

        if ($this->forAdmin) {
            return (new MailMessage)
                ->subject("New {$r->typeLabel()} request {$r->reference}")
                ->line("{$r->user->name} ({$r->user->email}) paid ".Money::format($r->amount_cents, $r->currency).'.')
                ->line("{$r->title} · {$r->turnaroundLabel()} · ".number_format($r->word_count).' words')
                ->line("Feedback due back by {$due}.")
                ->action('Open in admin', route('admin.requests.show', $r));
        }

        return (new MailMessage)
            ->subject("We've got your {$r->typeLabel()} request ({$r->reference})")
            ->greeting("Hi {$r->user->name},")
            ->line('Thanks! Your payment of '.Money::format($r->amount_cents, $r->currency).' was received and your files are with our team.')
            ->line("You'll get your feedback by {$due}.")
            ->action('View request', route('requests.show', $r));
    }
}

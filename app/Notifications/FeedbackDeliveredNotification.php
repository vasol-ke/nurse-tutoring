<?php

namespace App\Notifications;

use App\Models\DocumentRequest;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FeedbackDeliveredNotification extends Notification
{
    public function __construct(public DocumentRequest $request) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $r = $this->request;

        return (new MailMessage)
            ->subject("Your feedback is ready: {$r->title}")
            ->greeting("Hi {$r->user->name},")
            ->line("Your tutor has finished reviewing \"{$r->title}\". Log in to read the comments and download your feedback files.")
            ->action('Read your feedback', route('requests.show', $r))
            ->line('Questions about a comment? Reply to this email within 7 days and your tutor will clarify.');
    }
}

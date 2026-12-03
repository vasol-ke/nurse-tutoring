<?php

namespace App\Listeners;

use App\Events\DocumentRequestPaid;
use App\Models\User;
use App\Notifications\DocumentRequestPaidNotification;
use Illuminate\Support\Facades\Notification;

class SendDocumentRequestPaidNotifications
{
    public function handle(DocumentRequestPaid $event): void
    {
        $request = $event->request->loadMissing('user');

        $request->user->notify(new DocumentRequestPaidNotification($request, forAdmin: false));

        $admins = User::where('is_admin', true)->get();
        $admins->isNotEmpty()
            ? Notification::send($admins, new DocumentRequestPaidNotification($request, forAdmin: true))
            : Notification::route('mail', config('everwell.admin_email'))->notify(new DocumentRequestPaidNotification($request, forAdmin: true));
    }
}

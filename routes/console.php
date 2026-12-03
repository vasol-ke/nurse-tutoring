<?php

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('everwell:make-admin {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("No user with email {$email}. Register on the site first.");

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("{$email} is now an admin.");
})->purpose('Give an existing user access to the admin dashboard');

Artisan::command('everwell:expire-unpaid', function () {
    $count = Booking::where('status', Booking::STATUS_PENDING_PAYMENT)
        ->where('created_at', '<', now()->subDay())
        ->update(['status' => Booking::STATUS_CANCELLED]);

    $this->info("Cancelled {$count} unpaid bookings older than 24 hours.");
})->purpose('Free up slots held by bookings that were never paid')->hourly();

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        $email = config('everwell.admin_email');
        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            $this->command?->warn('ADMIN_PASSWORD is not set, so no admin was created. Register normally, then run: php artisan everwell:make-admin you@example.com');

            return;
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Everwell Admin', 'password' => $password],
        );
        $admin->forceFill(['is_admin' => true])->save();
    }
}

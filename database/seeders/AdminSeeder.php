<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;

/** Creates the first admin account from .env. Credentials are never written in code. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('site.admin_seed.email');
        $password = config('site.admin_seed.password');

        if (! $email || ! $password) {
            $this->command?->warn('No admin created: set ADMIN_SEED_EMAIL and ADMIN_SEED_PASSWORD in .env.');

            return;
        }

        AdminUser::firstOrCreate(['email' => $email], ['name' => 'Administrator', 'password' => $password]);
    }
}

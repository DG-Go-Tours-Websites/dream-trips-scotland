<?php

namespace App\Console\Commands;

use App\Models\AdminUser;
use App\Support\Security\PasswordPolicy;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** Adds an admin account, or sets a new password for an existing one. */
class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email} {--name=Administrator}';

    protected $description = 'Add an admin account or reset its password';

    public function handle(): int
    {
        $email = $this->argument('email');
        $password = (string) $this->secret('Password (12+ characters, mixed case, a number and a symbol)');

        $check = Validator::make(compact('email', 'password'), [
            'email' => ['required', 'email'],
            'password' => ['required', ...PasswordPolicy::rules($email, $this->option('name'))],
        ]);

        if ($check->fails()) {
            foreach ($check->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = AdminUser::firstOrNew(['email' => $email]);
        $user->name = $user->name ?: $this->option('name');
        $user->password = $password;
        $user->save();

        $this->info($user->wasRecentlyCreated ? "Account created for {$email}." : "Password changed for {$email}.");

        return self::SUCCESS;
    }
}

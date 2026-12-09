<?php

namespace App\Console\Commands;

use App\Models\AdminPasskey;
use App\Models\AdminUser;
use App\Models\BlockedIp;
use App\Models\Setting;
use Illuminate\Console\Command;

/** Way back in if the secret sign-in address is forgotten, an address is blocked or a phone is lost. */
class ResetSecurity extends Command
{
    protected $signature = 'admin:reset-security {--email= : Also remove this person\'s authenticator app and passkeys}';

    protected $description = 'Go back to /admin/login, unblock every address and switch off the two-step requirement';

    public function handle(): int
    {
        Setting::whereIn('key', ['admin_login_path', 'security_require_2fa'])->get()->each->delete();
        $unblocked = BlockedIp::count();
        BlockedIp::query()->get()->each->delete();
        $this->info("Sign-in address is /admin/login again, the two-step requirement is off, {$unblocked} blocked address(es) cleared.");

        if ($email = $this->option('email')) {
            $user = AdminUser::where('email', $email)->first();
            if (! $user) {
                $this->error("No admin account for {$email}.");

                return self::FAILURE;
            }
            $user->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null, 'two_factor_last_step' => null])->save();
            AdminPasskey::where('admin_user_id', $user->id)->get()->each->delete();
            $this->info("Authenticator app and passkeys removed for {$email}.");
        }

        return self::SUCCESS;
    }
}

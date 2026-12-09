<?php

namespace App\Support\Security;

use App\Models\AdminUser;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/**
 * Authenticator-app codes (TOTP, RFC 6238) and one-time recovery codes.
 * A code that has been used is refused for the rest of its time step, so a copied code cannot be replayed.
 */
class TwoFactor
{
    private const RECOVERY_CODES = 8;

    private Google2FA $totp;

    public function __construct()
    {
        $this->totp = new Google2FA;
    }

    public function newSecret(): string
    {
        return $this->totp->generateSecretKey(32);
    }

    /** The address an authenticator app scans. */
    public function uri(string $secret, string $email): string
    {
        return $this->totp->getQRCodeUrl(site('brand_name').' admin', $email, $secret);
    }

    /** The QR code as inline SVG markup (no image library or outside service needed). */
    public function qrSvg(string $secret, string $email): string
    {
        $options = new QROptions(['outputInterface' => QRMarkupSVG::class, 'outputBase64' => false, 'addQuietzone' => true, 'drawLightModules' => false]);

        return (new QRCode($options))->render($this->uri($secret, $email));
    }

    /** Check a code against a secret that is not yet saved (setting up). */
    public function checkNew(string $secret, string $code): bool
    {
        return $this->totp->verifyKeyNewer($secret, $this->digits($code), 0, 1) !== false;
    }

    /** Check a sign-in code for a user, and remember its time step so it works only once. */
    public function verify(AdminUser $user, string $code): bool
    {
        if (! $user->hasTwoFactor()) {
            return false;
        }

        $step = $this->totp->verifyKeyNewer($user->two_factor_secret, $this->digits($code), $user->two_factor_last_step ?? 0, 1);
        if ($step === false) {
            return false;
        }

        $user->forceFill(['two_factor_last_step' => $step])->save();

        return true;
    }

    /**
     * Fresh recovery codes. The plain codes are returned once to show the person; only hashes are kept.
     *
     * @return list<string>
     */
    public function newRecoveryCodes(AdminUser $user): array
    {
        $codes = array_map(fn () => Str::lower(Str::random(5).'-'.Str::random(5)), range(1, self::RECOVERY_CODES));
        $user->forceFill(['two_factor_recovery_codes' => array_map(fn ($code) => Hash::make($code), $codes)])->save();

        return $codes;
    }

    /** Use one recovery code (each works once). */
    public function useRecoveryCode(AdminUser $user, string $code): bool
    {
        $code = Str::lower(trim($code));
        $hashes = $user->two_factor_recovery_codes ?? [];

        foreach ($hashes as $i => $hash) {
            if (Hash::check($code, $hash)) {
                unset($hashes[$i]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($hashes)])->save();

                return true;
            }
        }

        return false;
    }

    public function recoveryCodesLeft(AdminUser $user): int
    {
        return count($user->two_factor_recovery_codes ?? []);
    }

    private function digits(string $code): string
    {
        return preg_replace('/\D/', '', $code);
    }
}

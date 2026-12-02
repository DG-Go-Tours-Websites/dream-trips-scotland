<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Google reCAPTCHA v2 ("I'm not a robot"). Keys come from the admin settings, else .env.
 * Verification fails closed: no keys, no token, no answer from Google all mean "rejected".
 * The only exception is the admin switch (reCAPTCHA tab), which staff can turn off for testing.
 */
class Recaptcha
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    /** Google's public test keys, which accept every submission. */
    private const TEST_SITE_KEY = '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';

    /** The admin switch. On unless staff turned it off. */
    public function enabled(): bool
    {
        return site('recaptcha_enabled') !== '0';
    }

    public function siteKey(): ?string
    {
        return site('recaptcha_site_key') ?: config('services.recaptcha.site_key');
    }

    public function usesTestKeys(): bool
    {
        return $this->siteKey() === self::TEST_SITE_KEY;
    }

    /** Where the keys in use come from: test, none, saved (in the admin) or env. */
    public function source(): string
    {
        return match (true) {
            $this->usesTestKeys() => 'test',
            ! $this->siteKey() => 'none',
            filled(site('recaptcha_site_key')) => 'saved',
            default => 'env',
        };
    }

    /** The last four characters of the saved secret: shows it is there without revealing it. */
    public function savedSecretMask(): ?string
    {
        $secret = filled(site('recaptcha_secret_key')) ? $this->secretKey() : null;

        return $secret ? '••••••••'.substr($secret, -4) : null;
    }

    public function verify(?string $token, ?string $ip = null): bool
    {
        if (! $this->enabled()) {
            return true;
        }

        $secret = $this->secretKey();

        if (! $token || ! $secret) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(8)->post(self::VERIFY_URL, array_filter([
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]));
        } catch (Throwable $e) {
            report($e);

            return false;
        }

        $passed = $response->successful() && $response->json('success') === true;

        if (! $passed) {
            // The codes explain setup mistakes, such as a wrong secret key. No keys are logged.
            Log::warning('reCAPTCHA rejected a submission.', ['status' => $response->status(), 'errors' => $response->json('error-codes')]);
        }

        return $passed;
    }

    /** Does Google recognise the secret key in use? Returns [passed, message]. No visitor token is needed. */
    public function checkSecret(): array
    {
        $secret = $this->secretKey();

        if (! $secret) {
            return [false, 'There is no secret key to check. Save one first.'];
        }

        try {
            $response = Http::asForm()->timeout(8)->post(self::VERIFY_URL, ['secret' => $secret, 'response' => 'key-check']);
        } catch (Throwable $e) {
            report($e);

            return [false, 'Google could not be reached, so the key could not be checked. Try again in a minute.'];
        }

        $codes = (array) $response->json('error-codes', []);

        return match (true) {
            in_array('invalid-input-secret', $codes, true) => [false, 'Google does not recognise this secret key. Check it was copied in full and is the secret of the same reCAPTCHA v2 (checkbox) pair as the site key.'],
            $response->json('success') === true, in_array('invalid-input-response', $codes, true) => [true, 'Google accepts this secret key.'],
            default => [false, 'Google gave an unexpected answer ('.($codes ? implode(', ', $codes) : 'status '.$response->status()).').'],
        };
    }

    private function secretKey(): ?string
    {
        // A secret saved in the admin is stored encrypted.
        if ($stored = site('recaptcha_secret_key')) {
            try {
                return Crypt::decryptString($stored);
            } catch (Throwable $e) {
                report($e);

                return null;
            }
        }

        return config('services.recaptcha.secret_key');
    }
}

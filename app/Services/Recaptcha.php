<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Google reCAPTCHA v2 ("I'm not a robot"). Keys come from the admin settings, else .env.
 * Verification fails closed: no keys, no token, no answer from Google all mean "rejected".
 */
class Recaptcha
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    /** Google's public test keys, which accept every submission. */
    private const TEST_SITE_KEY = '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';

    public function siteKey(): ?string
    {
        return site('recaptcha_site_key') ?: config('services.recaptcha.site_key');
    }

    public function usesTestKeys(): bool
    {
        return $this->siteKey() === self::TEST_SITE_KEY;
    }

    public function verify(?string $token, ?string $ip = null): bool
    {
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

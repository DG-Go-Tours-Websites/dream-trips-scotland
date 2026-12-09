<?php

namespace App\Support\Security;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * The shared threat network: AbuseIPDB (abuseipdb.com), a community list of addresses that have
 * attacked other sites. It needs the owner's free API key (Security tab) and stays off without one.
 *
 * - check(): the address's abuse confidence score (0-100), kept for a day so one address costs one lookup.
 * - report(): tells the network about an address we blocked for repeated failed sign-ins. Only the
 *   address and a fixed sentence are sent, never an email address or anything about our visitors.
 *
 * Any failure (no internet, a bad key, the free daily limit) counts as "not listed": the network can
 * block more, but it can never lock out staff because it is unreachable.
 */
class ThreatNetwork
{
    private const API = 'https://api.abuseipdb.com/api/v2';

    public function __construct(private SecuritySettings $settings) {}

    public function enabled(): bool
    {
        return $this->settings->threatEnabled();
    }

    /** True when the network scores this address at or above the chosen limit. */
    public function isListed(string $ip): bool
    {
        if (! $this->enabled() || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }

        $score = Cache::remember('threat.score.'.sha1($ip), now()->addDay(), fn () => $this->score($ip) ?? -1);

        return $score >= $this->settings->threatMinScore();
    }

    /** The score for one address, or null when the network could not be asked. Used by the Test button too. */
    public function score(string $ip, ?string $key = null): ?int
    {
        try {
            $response = Http::withHeaders(['Key' => $key ?? $this->settings->threatKey(), 'Accept' => 'application/json'])
                ->timeout(4)->get(self::API.'/check', ['ipAddress' => $ip, 'maxAgeInDays' => 90]);

            return $response->successful() ? (int) $response->json('data.abuseConfidenceScore') : null;
        } catch (Throwable) {
            return null;
        }
    }

    public function report(string $ip): void
    {
        if (! $this->settings->threatReport()) {
            return;
        }

        try {
            Http::withHeaders(['Key' => $this->settings->threatKey(), 'Accept' => 'application/json'])->timeout(4)->asForm()->post(self::API.'/report', [
                'ip' => $ip,
                'categories' => '18', // brute force
                'comment' => 'Repeated failed sign-in attempts against a website admin login.',
            ]);
        } catch (Throwable) {
            // Reporting is a courtesy; never let it break a sign-in.
        }
    }
}

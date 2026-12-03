<?php

namespace App\Services\Sheets;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Sends enquiries to a Google Sheet through the Apps Script web app pasted into that sheet
 * (resources/google-sheets/Code.gs). The web app address and the shared secret are saved in the
 * admin (Google Sheets tab), both encrypted. Off while either is missing or while staff pause it.
 */
class SheetsClient
{
    public function configured(): bool
    {
        return filled($this->url()) && filled($this->secret());
    }

    /** The admin switch. On unless staff paused the sync. */
    public function switchedOn(): bool
    {
        return site('sheets_enabled') !== '0';
    }

    public function enabled(): bool
    {
        return $this->configured() && $this->switchedOn();
    }

    public function url(): ?string
    {
        return $this->decrypt('sheets_url');
    }

    public function urlMask(): ?string
    {
        $url = $this->url();

        return $url ? '…'.substr($url, -12) : null;
    }

    public function secretMask(): ?string
    {
        $secret = $this->secret();

        return $secret ? '••••••••'.substr($secret, -4) : null;
    }

    /**
     * Adds or updates rows (keyed by column label). Returns the script's answer, e.g. ['added' => 1, 'updated' => 0].
     *
     * @param  list<array<string, string>>  $rows
     */
    public function send(array $rows): array
    {
        $response = Http::asJson()->acceptJson()->timeout(30)
            ->post((string) $this->url(), ['secret' => $this->secret(), 'tabs' => SheetRow::TABS, 'header' => SheetRow::header(), 'rows' => $rows]);

        $answer = $response->json();
        if (! $response->successful() || ! is_array($answer)) {
            throw new RuntimeException('The Google Sheet script did not answer as expected (status '.$response->status().'). Check the web app address and that it is deployed for "Anyone".');
        }
        if (($answer['ok'] ?? false) !== true) {
            throw new RuntimeException('The Google Sheet script refused the rows: '.mb_substr((string) ($answer['error'] ?? 'no reason given'), 0, 200));
        }

        return $answer;
    }

    private function secret(): ?string
    {
        return $this->decrypt('sheets_secret');
    }

    private function decrypt(string $key): ?string
    {
        $stored = site($key);
        if (! $stored) {
            return null;
        }

        try {
            return Crypt::decryptString($stored);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }
}

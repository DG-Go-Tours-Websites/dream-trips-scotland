<?php

namespace App\Services\Ghl;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * GoHighLevel API v2 for one sub-account, using a Private Integration Token.
 * Credentials saved in the admin (GoHighLevel tab, token stored encrypted) win over .env.
 * The integration is off while the token or location id is empty, or while staff paused it.
 * Failed requests throw; their messages contain the response, never the token.
 */
class GhlClient
{
    private const BASE_URL = 'https://services.leadconnectorhq.com';

    private const API_VERSION = '2021-07-28';

    /** Token and location id are both present (whether or not the sync is paused). */
    public function configured(): bool
    {
        return filled($this->token()) && filled($this->locationId());
    }

    /** The admin switch. On unless staff paused the sync. */
    public function switchedOn(): bool
    {
        return site('ghl_enabled') !== '0';
    }

    public function enabled(): bool
    {
        return $this->configured() && $this->switchedOn();
    }

    public function locationId(): ?string
    {
        return site('ghl_location_id') ?: config('services.ghl.location_id');
    }

    /** Where the credentials in use come from: saved (in the admin), env or none. */
    public function source(): string
    {
        return match (true) {
            ! $this->configured() => 'none',
            filled(site('ghl_api_token')) || filled(site('ghl_location_id')) => 'saved',
            default => 'env',
        };
    }

    /** The last four characters of the saved token: shows it is there without revealing it. */
    public function savedTokenMask(): ?string
    {
        $token = filled(site('ghl_api_token')) ? $this->token() : null;

        return $token ? '••••••••'.substr($token, -4) : null;
    }

    public function location(): array
    {
        return $this->http()->get("/locations/{$this->locationId()}")->throw()->json('location') ?? [];
    }

    /** @return array<int, array{id: string, name: string}> */
    public function customFields(): array
    {
        return $this->http()->get("/locations/{$this->locationId()}/customFields")->throw()->json('customFields') ?? [];
    }

    public function createCustomField(string $name, string $dataType): array
    {
        return $this->http()->post("/locations/{$this->locationId()}/customFields", [
            'name' => $name,
            'dataType' => $dataType,
            'model' => 'contact',
        ])->throw()->json('customField') ?? [];
    }

    /** Field name => id, cached for an hour. */
    public function fieldIds(bool $fresh = false): array
    {
        $key = 'ghl.field_ids.'.$this->locationId();

        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, now()->addHour(), fn () => collect($this->customFields())->pluck('id', 'name')->all());
    }

    /** The existing contact with this email, or null. */
    public function findByEmail(string $email): ?array
    {
        return $this->http()->get('/contacts/search/duplicate', ['locationId' => $this->locationId(), 'email' => $email])
            ->throw()->json('contact');
    }

    /** Create or update a contact; returns its id. */
    public function upsertContact(array $contact): string
    {
        $id = $this->http()->post('/contacts/upsert', ['locationId' => $this->locationId()] + $contact)->throw()->json('contact.id');

        return $id ?: throw new \RuntimeException('GoHighLevel did not return a contact id.');
    }

    /** Adds tags without removing the contact's other tags (upsert would replace them). */
    public function addTags(string $contactId, array $tags): void
    {
        $this->http()->post("/contacts/{$contactId}/tags", ['tags' => $tags])->throw();
    }

    public function deleteContact(string $contactId): void
    {
        $this->http()->delete("/contacts/{$contactId}")->throw();
    }

    private function token(): ?string
    {
        // A token saved in the admin is stored encrypted.
        if ($stored = site('ghl_api_token')) {
            try {
                return Crypt::decryptString($stored);
            } catch (Throwable $e) {
                report($e);

                return null;
            }
        }

        return config('services.ghl.token');
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(self::BASE_URL)
            ->withToken((string) $this->token())
            ->withHeaders(['Version' => self::API_VERSION])
            ->acceptJson()
            ->timeout(15);
    }
}

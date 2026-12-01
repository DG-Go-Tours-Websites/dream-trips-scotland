<?php

namespace App\Services\Ghl;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * GoHighLevel API v2 for one sub-account, using a Private Integration Token from .env.
 * The integration is off while the token or location id is empty.
 * Failed requests throw; their messages contain the response, never the token.
 */
class GhlClient
{
    private const BASE_URL = 'https://services.leadconnectorhq.com';

    private const API_VERSION = '2021-07-28';

    public function enabled(): bool
    {
        return filled(config('services.ghl.token')) && filled($this->locationId());
    }

    public function locationId(): ?string
    {
        return config('services.ghl.location_id');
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

    private function http(): PendingRequest
    {
        return Http::baseUrl(self::BASE_URL)
            ->withToken((string) config('services.ghl.token'))
            ->withHeaders(['Version' => self::API_VERSION])
            ->acceptJson()
            ->timeout(15);
    }
}

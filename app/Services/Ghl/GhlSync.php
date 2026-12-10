<?php

namespace App\Services\Ghl;

use App\Models\Enquiry;
use App\Models\Package;
use Illuminate\Support\Facades\Log;

/** Sends one enquiry to GoHighLevel: creates or updates the contact by email, then adds tags. */
class GhlSync
{
    public function __construct(private GhlClient $client) {}

    public function sync(Enquiry $enquiry): void
    {
        $ids = $this->client->fieldIds();
        $existing = $this->client->findByEmail($enquiry->email);

        $contactId = $this->client->upsertContact($this->contact($enquiry, $ids, $existing));
        $this->client->addTags($contactId, $this->tags($enquiry));

        $enquiry->forceFill([
            'ghl_status' => 'synced',
            'ghl_contact_id' => $contactId,
            'ghl_error' => null,
            'ghl_synced_at' => now(),
        ])->save();
    }

    /** The upsert body. First-touch fields are only sent when the contact has none yet. */
    public function contact(Enquiry $enquiry, array $ids, ?array $existing = null): array
    {
        $values = GhlFields::details($enquiry) + GhlFields::tracking($enquiry, 'last');

        if (! $this->hasFirstTouch($ids, $existing)) {
            $values += array_filter(GhlFields::tracking($enquiry, 'first'), fn ($value) => $value !== '');
        }

        $missing = array_diff(array_keys($values), array_keys($ids));
        if ($missing) {
            Log::warning('GoHighLevel custom fields are missing. Run "php artisan ghl:setup".', ['fields' => array_values($missing)]);
        }

        $fields = [];
        foreach (array_intersect_key($values, $ids) as $name => $value) {
            $fields[] = ['id' => $ids[$name], 'fieldValue' => $value];
        }

        $contact = [
            'firstName' => $enquiry->first_name,
            'lastName' => $enquiry->last_name,
            'email' => $enquiry->email,
            'phone' => $enquiry->phone,
            'customFields' => $fields,
        ];

        // "source" is set once, when the contact is created.
        if (! $existing) {
            $contact['source'] = (string) site('brand_name');
        }

        return $contact;
    }

    /** Tags: brand, enquiry source, the tour type of the package asked about (Self Drive, Chauffeur Driven, Coach Tours), form name. */
    public function tags(Enquiry $enquiry): array
    {
        return array_values(array_unique(array_filter([
            site('brand_name'),
            $enquiry->source,
            $this->tourType($enquiry),
            $enquiry->form_name,
        ])));
    }

    /** The name of the tour type the enquiry's package belongs to, or null when there is no package (or it was removed). */
    private function tourType(Enquiry $enquiry): ?string
    {
        return $enquiry->package_id
            ? Package::withTrashed()->with('tourType')->find($enquiry->package_id)?->tourType?->name
            : null;
    }

    private function hasFirstTouch(array $ids, ?array $existing): bool
    {
        $firstIds = array_filter($ids, fn ($name) => str_ends_with($name, '_first'), ARRAY_FILTER_USE_KEY);

        return collect($existing['customFields'] ?? [])
            ->contains(fn ($field) => in_array($field['id'] ?? null, $firstIds, true) && filled($field['value'] ?? $field['fieldValue'] ?? null));
    }
}

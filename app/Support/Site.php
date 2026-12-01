<?php

namespace App\Support;

use App\Models\Media;
use App\Models\Setting;

/**
 * Read-only access to site settings, loaded once per request.
 * Use site('phone') in views.
 */
class Site
{
    private ?array $values = null;

    private array $media = [];

    public function get(string $key, ?string $default = null): ?string
    {
        $this->values ??= Setting::query()->pluck('value', 'key')->all();

        return filled($this->values[$key] ?? null) ? $this->values[$key] : $default;
    }

    /** The image referenced by a "*_media_id" setting. */
    public function media(string $key): ?Media
    {
        $id = $this->get($key);

        return $id ? ($this->media[$id] ??= Media::find($id)) : null;
    }

    /** "+1 866-217-6809" -> "+18662176809" for tel: links. */
    public function telHref(): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $this->get('phone'));
    }
}

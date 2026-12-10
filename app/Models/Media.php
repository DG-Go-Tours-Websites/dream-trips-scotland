<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/** An image stored as responsive WebP files, or a placeholder waiting for the real file. */
class Media extends Model
{
    use SoftDeletes;

    protected $table = 'media';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['variants' => 'array', 'is_placeholder' => 'boolean'];
    }

    /** URL of the smallest generated file that is at least $width wide (the largest by default). */
    public function url(?int $width = null): ?string
    {
        if ($this->is_placeholder || empty($this->variants)) {
            return null;
        }

        $widths = collect($this->variants)->sort()->values();
        $pick = $width ? ($widths->first(fn ($w) => $w >= $width) ?? $widths->last()) : $widths->last();

        return Storage::disk('public')->url("{$this->directory}/{$pick}.webp");
    }

    public function srcset(): string
    {
        return collect($this->variants)->sort()
            ->map(fn ($w) => Storage::disk('public')->url("{$this->directory}/{$w}.webp")." {$w}w")
            ->implode(', ');
    }
}

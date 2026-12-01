<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    /** Records that hold wording only, or are served by another route. */
    public const HIDDEN = ['home', 'shared', 'package-template', 'packages'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['noindex' => 'boolean'];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function socialImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'social_media_id');
    }
}

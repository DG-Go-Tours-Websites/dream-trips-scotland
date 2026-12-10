<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'overnights' => 'array',
            'perks' => 'array',
            'offer_ends_at' => 'datetime',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'noindex' => 'boolean',
        ];
    }

    public function tourType(): BelongsTo
    {
        return $this->belongsTo(TourType::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function cardImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'card_media_id');
    }

    public function heroImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'hero_media_id');
    }

    public function mapImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'map_media_id');
    }

    public function socialImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'social_media_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PackageImage::class)->orderBy('sort_order');
    }

    public function itineraryDays(): HasMany
    {
        return $this->hasMany(ItineraryDay::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(PackageFaq::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * The countdown line on a card, or null once the offer date has passed.
     * It is always derived from offer_ends_at so an expired claim is never shown.
     */
    public function urgencyText(): ?string
    {
        if (! $this->offer_ends_at || $this->offer_ends_at->isPast()) {
            return null;
        }

        if ($this->urgency_label) {
            return $this->urgency_label;
        }

        $hours = max(1, (int) ceil(now()->diffInMinutes($this->offer_ends_at) / 60));
        $days = (int) ceil($hours / 24);

        if ($this->urgency_style === 'price_rise') {
            return 'Prices go up in '.$days.' '.str('day')->plural($days);
        }

        return $hours <= 24
            ? 'Only '.$hours.' '.str('hour')->plural($hours).' left'
            : 'Only '.$days.' '.str('day')->plural($days).' left';
    }
}

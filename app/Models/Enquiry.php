<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'won' => 'Won', 'lost' => 'Lost'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'quiz_answers' => 'array',
            'consent' => 'boolean',
            'consented_at' => 'datetime',
            'first_touch' => 'array',
            'last_touch' => 'array',
            'ghl_synced_at' => 'datetime',
            'sheet_synced_at' => 'datetime',
        ];
    }

    public function notes(): HasMany
    {
        return $this->hasMany(EnquiryNote::class)->latest()->latest('id');
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /** The inbox filters: search, status, source, form, and a received date range. */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['q'] ?? null, function (Builder $q, string $term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn (Builder $w) => $w->where('first_name', 'like', $like)->orWhere('last_name', 'like', $like)
                    ->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like)->orWhere('package_name', 'like', $like));
            })
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['source'] ?? null, fn (Builder $q, string $source) => $q->where('source', $source))
            ->when($filters['form'] ?? null, fn (Builder $q, string $form) => $q->where('form_name', $form))
            ->when($filters['from'] ?? null, fn (Builder $q, string $from) => $q->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn (Builder $q, string $to) => $q->whereDate('created_at', '<=', $to));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuizStep extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuizOption::class)->orderBy('sort_order');
    }

    /** Active steps with their active options, in display order. */
    public function scopeForDisplay(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')
            ->with(['options' => fn ($q) => $q->where('is_active', true)->with('image')]);
    }
}

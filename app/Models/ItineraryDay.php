<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItineraryDay extends Model
{
    protected $table = 'package_itinerary_days';

    protected $guarded = [];

    public $timestamps = false;

    protected function casts(): array
    {
        return ['media_ids' => 'array'];
    }
}

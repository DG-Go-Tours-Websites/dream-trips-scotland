<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array', 'is_active' => 'boolean'];
    }
}

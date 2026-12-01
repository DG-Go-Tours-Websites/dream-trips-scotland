<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Key/value site settings. Read them through App\Support\Site, not directly. */
class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];
}

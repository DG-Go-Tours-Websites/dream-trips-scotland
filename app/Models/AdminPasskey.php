<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A passkey (WebAuthn credential) that signs an admin in. credential_source holds the library's record. */
class AdminPasskey extends Model
{
    protected $guarded = [];

    protected $hidden = ['credential_source'];

    protected function casts(): array
    {
        return ['last_used_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_user_id');
    }
}

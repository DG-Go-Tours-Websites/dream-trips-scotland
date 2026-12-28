<?php

namespace App\Models;

use App\Support\Audit\ActivityRecorder;
use Illuminate\Database\Eloquent\Model;

/**
 * Form changes an admin had not saved when the inactivity sign-out ended their session (one per person and page).
 * Not content, so it is left out of the History log. Passwords, keys and tokens are never kept.
 */
class AdminDraft extends Model
{
    /** Drafts nobody came back for are deleted after this many days. */
    public const KEEP_DAYS = 7;

    /** Signing in returns someone to their draft only if it is this recent (hours). */
    public const RETURN_HOURS = 24;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['fields' => 'array'];
    }

    public static function hashOf(string $path): string
    {
        return sha1($path);
    }

    /** Only an address inside the staff area, as a plain path (never another site). */
    public static function validPath(mixed $path): bool
    {
        return is_string($path)
            && strlen($path) <= 500
            && str_starts_with($path, '/admin/')
            && ! str_starts_with($path, '//')
            && ! str_contains($path, '\\')
            && ! preg_match('/[\x00-\x1F\x7F]/', $path);
    }

    public static function forPath(int $userId, string $path): ?self
    {
        return self::where('admin_user_id', $userId)->where('path_hash', self::hashOf($path))->first();
    }

    /** The person's newest draft that is recent enough to send them back to. */
    public static function latestFor(int $userId): ?self
    {
        return self::where('admin_user_id', $userId)
            ->where('updated_at', '>=', now()->subHours(self::RETURN_HOURS))
            ->latest('updated_at')
            ->first();
    }

    public static function purgeOld(): void
    {
        self::where('updated_at', '<', now()->subDays(self::KEEP_DAYS))->delete();
    }

    /** Remove anything secret-looking, at any depth, and the form's own bookkeeping fields. */
    public static function clean(array $fields): array
    {
        $clean = [];
        foreach ($fields as $key => $value) {
            if (in_array($key, ['_token', '_method', 'path'], true) || preg_match(ActivityRecorder::SECRET, (string) $key)) {
                continue;
            }
            $clean[$key] = is_array($value) ? self::clean($value) : $value;
        }

        return $clean;
    }
}

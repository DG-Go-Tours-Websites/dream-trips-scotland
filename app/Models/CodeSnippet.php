<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A script, style or block of HTML an Admin adds to the public pages (admin Header & Footer tab).
 * The code is trusted: it is printed as typed, never cleaned. Only Admins can write it.
 */
class CodeSnippet extends Model
{
    public const TYPES = ['script' => 'Script', 'style' => 'Style', 'html' => 'HTML'];

    public const PLACEMENTS = [
        'head' => 'In <head>',
        'body_start' => 'Start of <body>',
        'body_end' => 'End of <body>',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['pages' => 'array', 'is_active' => 'boolean'];
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function placementLabel(): string
    {
        return self::PLACEMENTS[$this->placement] ?? $this->placement;
    }

    /** Does it run on this public address ("/" or "/self-drive")? */
    public function appliesTo(string $path): bool
    {
        return $this->scope === 'all' || in_array($path, $this->pages ?? [], true);
    }

    /**
     * What is printed. A script or style pasted without its tags is wrapped for the visitor's browser;
     * anything that already has tags (a vendor's snippet) and all HTML is printed unchanged.
     */
    public function output(): string
    {
        $code = trim((string) $this->code);

        return match (true) {
            $this->type === 'script' && ! preg_match('/<script[\s>]/i', $code) => "<script>\n{$code}\n</script>",
            $this->type === 'style' && ! preg_match('/<(style|link)[\s>]/i', $code) => "<style>\n{$code}\n</style>",
            default => $code,
        };
    }
}

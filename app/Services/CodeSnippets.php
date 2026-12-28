<?php

namespace App\Services;

use App\Models\CodeSnippet;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/** Finds the Header & Footer code that belongs at one place on the page being shown. */
class CodeSnippets
{
    /** The address as stored: "/" for the home page, otherwise "/slug" or "/package/slug". Query strings are ignored. */
    public static function path(string $requestPath): string
    {
        return '/'.trim($requestPath, '/');
    }

    public function html(string $placement, string $requestPath): HtmlString
    {
        $path = self::path($requestPath);

        return new HtmlString($this->active()
            ->filter(fn (CodeSnippet $snippet) => $snippet->placement === $placement && $snippet->appliesTo($path))
            ->map(fn (CodeSnippet $snippet) => "<!-- {$this->label($snippet)} -->\n".$snippet->output())
            ->implode("\n"));
    }

    /** One query a page, shared by the three places on it. A missing table must never take a public page down. */
    private function active(): Collection
    {
        $request = request();

        if (! $request->attributes->has('code_snippets')) {
            $request->attributes->set('code_snippets', rescue(fn () => CodeSnippet::where('is_active', true)->orderBy('id')->get(), collect(), false));
        }

        return $request->attributes->get('code_snippets');
    }

    private function label(CodeSnippet $snippet): string
    {
        // No run of hyphens, so the name can never close the comment ("-->" or "--!>").
        return 'Header & Footer: '.preg_replace('/-{2,}/', '-', strip_tags($snippet->name));
    }
}

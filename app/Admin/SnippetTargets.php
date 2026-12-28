<?php

namespace App\Admin;

use App\Models\Article;
use App\Models\Package;
use App\Models\Page;

/** The public pages a Header & Footer entry can be limited to: address => name, in groups. */
class SnippetTargets
{
    /** @return array<string, array<string, string>> group => [address => name] */
    public static function groups(): array
    {
        $pages = ['/' => 'Home page', '/packages' => 'All packages'];
        foreach (Page::whereNotIn('slug', Page::HIDDEN)->orderBy('title')->get(['slug', 'title']) as $page) {
            $pages['/'.$page->slug] = $page->title;
        }

        $groups = ['Pages' => $pages];

        $packages = Package::published()->orderBy('title')->get(['slug', 'title'])->mapWithKeys(fn ($package) => ['/package/'.$package->slug => $package->title])->all();
        if ($packages) {
            $groups['Tour packages'] = $packages;
        }

        $articles = Article::where('is_published', true)->orderBy('title')->get(['slug', 'title'])->mapWithKeys(fn ($article) => ['/'.$article->slug => $article->title])->all();
        if ($articles) {
            $groups['Articles'] = $articles;
        }

        return $groups;
    }

    /** Every address that may be chosen. */
    public static function addresses(): array
    {
        return collect(self::groups())->flatMap(fn ($group) => array_keys($group))->all();
    }

    /** Names for a list of saved addresses (an address whose page was removed shows as itself). */
    public static function names(array $addresses): array
    {
        $known = collect(self::groups())->collapse();

        return collect($addresses)->map(fn ($address) => $known[$address] ?? $address)->all();
    }
}

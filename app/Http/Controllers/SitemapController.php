<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Package;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Every indexable address, built from the database on each request. */
    public function sitemap(): Response
    {
        $pages = Page::whereNotIn('slug', ['shared', 'package-template'])->where('noindex', false)->orderBy('id')->get()
            ->map(fn (Page $page) => [$page->slug === 'home' ? url('/') : url($page->slug), $page->updated_at]);

        $packages = Package::published()->where('noindex', false)->orderBy('id')->get()
            ->map(fn (Package $package) => [route('packages.show', $package), $package->updated_at]);

        $articles = Article::where('is_published', true)->where('noindex', false)->orderBy('id')->get()
            ->map(fn (Article $article) => [url($article->slug), $article->updated_at]);

        return response()
            ->view('sitemap', ['urls' => $pages->concat($packages)->concat($articles)])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /thank-you', '', 'Sitemap: '.url('sitemap.xml'), ''];

        return response(implode("\n", $lines))->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}

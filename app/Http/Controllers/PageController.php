<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\AuthController;
use App\Models\Article;
use App\Models\Page;
use App\Services\PageSections;
use App\Support\Security\LoginAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(private PageSections $sections) {}

    public function home(): View
    {
        return $this->render($this->page('home') ?? abort(404));
    }

    /** Any single-segment address: a page, an article, or an old address that has moved. */
    public function show(Request $request, string $slug): View|RedirectResponse
    {
        // The secret admin sign-in address (Security tab) looks like any other page to everyone else.
        if (LoginAddress::matches($slug)) {
            return app(AuthController::class)->create($request);
        }

        if (! in_array($slug, Page::HIDDEN, true) && $page = $this->page($slug)) {
            return $this->render($page);
        }

        if ($article = Article::where('slug', $slug)->where('is_published', true)->with('image')->first()) {
            return view('pages.article', [
                'article' => $article,
                'others' => Article::where('is_published', true)->whereKeyNot($article->id)->orderBy('id')->with('image')->limit(3)->get(),
            ]);
        }

        return $this->missing($request);
    }

    /** Permanent redirect for an address listed in config/redirects.php, otherwise 404. */
    public function missing(Request $request): RedirectResponse
    {
        $target = config('redirects')[$request->path()] ?? null;

        return $target ? redirect($target, 301) : abort(404);
    }

    private function page(string $slug): ?Page
    {
        return Page::with(['sections', 'socialImage'])->where('slug', $slug)->first();
    }

    private function render(Page $page): View
    {
        $sections = $this->sections->for($page);

        return view('pages.show', [
            'page' => $page,
            'sections' => $sections,
            'images' => $this->sections->images($sections),
        ]);
    }
}

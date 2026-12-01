<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Media;
use App\Models\Page;
use App\Models\Partner;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $page = Page::with(['sections', 'socialImage'])->where('slug', 'home')->firstOrFail();
        $sections = $page->sections->where('is_active', true)->mapWithKeys(fn ($s) => [$s->key => $s->data]);

        // Sections keep image ids inside their data; load them all with one query.
        $ids = collect($sections->all())->dot()->filter(fn ($v, $k) => str_ends_with($k, '.image'));

        return view('pages.home', [
            'page' => $page,
            'sections' => $sections,
            'images' => Media::findMany($ids->values())->keyBy('id'),
            'quizSteps' => QuizStep::forDisplay()->get()->filter(fn ($step) => $step->options->isNotEmpty())->values(),
            'tourTypes' => TourType::where('is_active', true)->orderBy('sort_order')
                ->with([
                    'image',
                    'packages' => fn ($q) => $q->published()->where('is_featured', true)->orderBy('sort_order')->with('cardImage'),
                ])->get(),
            'testimonials' => Testimonial::where('context', 'home')->where('is_active', true)->orderBy('sort_order')->with('image')->get(),
            'partners' => Partner::where('is_active', true)->orderBy('sort_order')->with('image')->get(),
            'articles' => Article::where('is_published', true)->orderBy('id')->with('image')->limit(3)->get(),
        ]);
    }
}

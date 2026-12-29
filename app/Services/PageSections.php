<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Partner;
use App\Models\QuizStep;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Support\Collection;

/**
 * Prepares a designed page. Each section has a type (its key unless data "type" says
 * otherwise) rendered by resources/views/sections/{type}.blade.php, with wording from
 * data. A section can reuse another page's section with data {"shared": "home.payments"};
 * any other keys given alongside "shared" override the shared wording.
 */
class PageSections
{
    /**
     * @return Collection<int, array{type: string, content: array, data: array}>
     */
    public function for(Page $page): Collection
    {
        $page->loadMissing('sections');
        $rows = $page->sections->where('is_active', true)->values();
        $shared = $this->shared($rows->pluck('data.shared')->filter()->all());

        return $rows->map(function (PageSection $section) use ($shared) {
            $content = $section->data;
            $key = $section->key;

            if ($reference = $content['shared'] ?? null) {
                if (! $source = $shared->get($reference)) {
                    return null;
                }
                $content = array_replace($source->data, $content);
                $key = $source->key;
            }

            $type = $content['type'] ?? $key;

            // Sections that only hold wording for another section (the survey card) have no view.
            if (! view()->exists("sections.{$type}")) {
                return null;
            }

            return ['type' => $type, 'content' => $content, 'data' => $this->data($type, $content)];
        })->filter()->values();
    }

    /** All images referenced by "image" keys in the sections, loaded with one query. */
    public function images(Collection $sections): Collection
    {
        $ids = $sections->pluck('content')->dot()
            ->filter(fn ($value, $key) => str_ends_with($key, '.image') && $value)
            ->values();

        return Media::findMany($ids)->keyBy('id');
    }

    /** One section's wording by "page.key", or null. */
    public function content(string $reference): ?array
    {
        return $this->shared([$reference])->get($reference)?->data;
    }

    /** @return Collection<string, PageSection> keyed by "page.key" */
    private function shared(array $references): Collection
    {
        if (! $references) {
            return collect();
        }

        $slugs = array_unique(array_map(fn ($r) => strtok($r, '.'), $references));

        return PageSection::with('page')
            ->whereHas('page', fn ($q) => $q->whereIn('slug', $slugs))
            ->get()
            ->keyBy(fn (PageSection $s) => "{$s->page->slug}.{$s->key}");
    }

    /** Database records a section type needs besides its wording. */
    private function data(string $type, array $content): array
    {
        return match ($type) {
            'hero' => ($content['panel'] ?? 'quiz') === 'quiz' ? [
                'quiz' => ($this->content('home.quiz') || ! empty($content['quiz_heading'])) ? array_merge($this->content('home.quiz') ?? [], array_filter(['heading' => $content['quiz_heading'] ?? null, 'compact' => ! empty($content['quiz_heading']) ? ($content['quiz_title'] ?? true) : null, 'stats' => $content['quiz_stats'] ?? null])) : null,
                'quizSteps' => QuizStep::forDisplay()->get()->filter(fn ($step) => $step->options->isNotEmpty())->values(),
            ] : [],
            'journeys' => ['tourTypes' => TourType::where('is_active', true)->orderBy('sort_order')->with('image')->get()],
            'packages' => ['tourTypes' => TourType::where('is_active', true)->orderBy('sort_order')
                ->with(['packages' => fn ($q) => $q->published()->where('is_featured', true)->orderBy('home_order')->with('cardImage')])
                ->get()],
            // "packages" (a list of package addresses) picks exactly those, in that order, instead of filtering.
            'package-grid' => ['packages' => ! empty($content['packages']) ? Package::published()
                ->whereIn('slug', $content['packages'])->with('cardImage')->get()
                ->sortBy(fn (Package $p) => array_search($p->slug, $content['packages'], true))->values()
                : Package::published()
                    ->when($content['tour_type'] ?? null, fn ($q, $slug) => $q->whereRelation('tourType', 'slug', $slug))
                    ->when($content['destination'] ?? null, fn ($q, $slug) => $q->whereRelation('destination', 'slug', $slug))
                    ->when($content['featured'] ?? false, fn ($q) => $q->where('is_featured', true)->orderBy('home_order'))
                    ->when($content['limit'] ?? null, fn ($q, $limit) => $q->limit($limit))
                    ->orderBy('sort_order')->orderBy('id')->with('cardImage')->get()],
            'testimonials', 'stories', 'customer-reviews' => ['testimonials' => Testimonial::where('context', $content['context'] ?? 'home')
                ->where('is_active', true)->orderBy('sort_order')->with('image')->get()],
            'partners' => ['partners' => Partner::where('is_active', true)->orderBy('sort_order')->with('image')->get()],
            'articles' => ['articles' => Article::where('is_published', true)->orderBy('id')->with('image')->get()],
            'team' => ['members' => TeamMember::where('page', $content['members_of'])->where('is_active', true)
                ->orderBy('sort_order')->with('image')->get()],
            'faq-list' => ['faqs' => Faq::where('is_active', true)->orderBy('sort_order')->get()],
            default => [],
        };
    }
}

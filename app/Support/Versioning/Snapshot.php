<?php

namespace App\Support\Versioning;

use App\Models\Article;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Partner;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A full copy of one item, with its related rows, as History stores it:
 * ['attributes' => [column => value], 'relations' => [name => rows]].
 *
 * Only the content types listed here are versioned. Enquiries and staff accounts are not.
 */
class Snapshot
{
    public const VERSIONED = [
        Package::class, Page::class, QuizStep::class, Article::class, Testimonial::class, TeamMember::class,
        Partner::class, Faq::class, TourType::class, Destination::class, Media::class,
    ];

    /** What can sit in the Trash: address in the admin => [model, name staff know it by]. */
    public const TRASHABLE = [
        'packages' => [Package::class, 'Package'],
        'articles' => [Article::class, 'Article'],
        'testimonials' => [Testimonial::class, 'Testimonial'],
        'team' => [TeamMember::class, 'Staff member'],
        'partners' => [Partner::class, 'Partner'],
        'faqs' => [Faq::class, 'FAQ'],
        'tour-types' => [TourType::class, 'Tour type'],
        'destinations' => [Destination::class, 'Destination'],
        'survey-options' => [QuizOption::class, 'Survey option'],
        'survey-questions' => [QuizStep::class, 'Survey question'],
        'images' => [Media::class, 'Image'],
    ];

    private const SKIP = ['id', 'created_at', 'updated_at', 'deleted_at'];

    /** The item by its id, whether or not it is in the Trash. */
    public static function find(string $class, mixed $id): ?Model
    {
        $query = $class::query();
        if (in_array(SoftDeletes::class, class_uses_recursive($class), true)) {
            $query->withTrashed();
        }

        return $query->find($id);
    }

    public static function take(Model $model): array
    {
        $snapshot = ['attributes' => self::attributes($model), 'relations' => []];

        if ($model instanceof Package) {
            $snapshot['relations'] = [
                'gallery' => $model->images()->with('media')->get()->map(fn ($image) => ['media_id' => (int) $image->media_id, 'alt' => (string) $image->media?->alt])->all(),
                'itinerary' => $model->itineraryDays()->get()->map(fn ($day) => ['title' => $day->title, 'body' => $day->body, 'media_ids' => array_map('intval', $day->media_ids ?? [])])->all(),
                'faqs' => $model->faqs()->get()->map(fn ($faq) => ['question' => $faq->question, 'answer' => $faq->answer])->all(),
            ];
        } elseif ($model instanceof QuizStep) {
            $snapshot['relations']['options'] = $model->options()->get()
                ->map(fn (QuizOption $option) => ['id' => $option->id] + self::attributes($option, ['quiz_step_id']))->all();
        } elseif ($model instanceof Page) {
            $snapshot['relations']['sections'] = $model->sections()->get()
                ->mapWithKeys(fn ($section) => [$section->id => self::attributes($section, ['page_id'])])->all();
        }

        return $snapshot;
    }

    private static function attributes(Model $model, array $except = []): array
    {
        $values = [];
        foreach (array_diff_key($model->getAttributes(), array_flip([...self::SKIP, ...$except])) as $name => $value) {
            $cast = $model->getCasts()[$name] ?? null;
            $values[$name] = match (true) {
                $value === null => null,
                $cast === 'array' => is_string($value) ? json_decode($value, true) : $value,
                $cast === 'boolean' => (bool) $value,
                // Dates stay as they are stored.
                $value instanceof \DateTimeInterface => $value->format('Y-m-d H:i:s'),
                default => $value,
            };
            // Nothing is nothing, whether it was stored as empty text, an empty list or not at all.
            if ($values[$name] === '' || $values[$name] === []) {
                $values[$name] = null;
            }
        }

        return $values;
    }

    /** The same content, however the database happened to type it. */
    public static function same(?array $a, ?array $b): bool
    {
        $normal = function (mixed $value) use (&$normal) {
            if (is_array($value)) {
                if (! array_is_list($value)) {
                    ksort($value);
                }

                return array_map($normal, $value);
            }

            return is_bool($value) ? (string) (int) $value : ($value === null ? null : (string) $value);
        };

        return $normal($a) === $normal($b);
    }
}

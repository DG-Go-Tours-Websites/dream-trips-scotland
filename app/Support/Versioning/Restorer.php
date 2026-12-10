<?php

namespace App\Support\Versioning;

use App\Admin\ContentTypes;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Requests\PackageRequest;
use App\Models\ActivityLog;
use App\Models\Destination;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Models\TourType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Puts a version from History back.
 *
 * Nothing is written straight from a snapshot: the chosen fields are laid over the item as it is now
 * and sent through the same controller code a normal save uses, so the same validation and the same
 * HTML sanitiser apply. The save is recorded in History like any other, so it can be undone too.
 *
 * "Fields" are what staff can tick: each column, each related list (gallery, itinerary, questions,
 * options) and each page section.
 */
class Restorer
{
    private const LISTS = ['gallery', 'itinerary', 'faqs', 'options'];

    private const SETTINGS = ['brand_name', 'legal_name', 'phone', 'email', 'address', 'notification_emails', 'footer_text', 'default_seo_title', 'default_meta_description', 'gtm_id', 'facebook_url', 'instagram_url', 'pinterest_url', 'youtube_url', 'logo_media_id', 'footer_logo_media_id', 'favicon_media_id', 'default_social_media_id'];

    /** Whether an entry has anything that can be put back. */
    public function restorable(ActivityLog $entry): bool
    {
        if ($entry->action === 'purged' || ! $entry->subject_model || ($entry->before_state === null && $entry->after_state === null)) {
            return false;
        }

        return $entry->subject_model !== Setting::class
            || (bool) array_intersect(self::SETTINGS, array_keys($entry->after_state['attributes'] ?? []));
    }

    /** The versions this entry holds: "before" the change and "after" it. */
    public function versions(ActivityLog $entry): array
    {
        return array_keys(array_filter(['before' => $entry->before_state, 'after' => $entry->after_state], fn ($state) => $state !== null));
    }

    /**
     * What restoring would do, without changing anything.
     *
     * @return array{problem: ?string, model: ?Model, trashed: bool, fields: array, warnings: array<int, string>, slugTaken: ?string}
     */
    public function plan(ActivityLog $entry, string $version): array
    {
        $plan = ['problem' => null, 'model' => null, 'trashed' => false, 'fields' => [], 'warnings' => [], 'slugTaken' => null];
        $class = $entry->subject_model;
        $state = $version === 'after' ? $entry->after_state : $entry->before_state;

        if (! $this->restorable($entry) || $state === null) {
            return ['problem' => 'This entry holds no version that can be restored.'] + $plan;
        }

        if ($class === Setting::class) {
            $current = ['attributes' => Setting::pluck('value', 'key')->all(), 'relations' => []];
        } else {
            $model = Snapshot::find($class, $entry->subject_id);
            if (! $model) {
                return ['problem' => 'This item has been deleted permanently, so it cannot be restored.'] + $plan;
            }
            $plan['model'] = $model;
            $plan['trashed'] = method_exists($model, 'trashed') && $model->trashed();
            $current = Snapshot::take($model);
        }

        $target = $this->fields($class, $state);
        $now = $this->fields($class, $current);

        foreach ($target as $key => $value) {
            // A section that has since been removed from the page cannot come back.
            if (str_starts_with($key, 'section:') && ! array_key_exists($key, $now)) {
                $plan['warnings'][] = 'A page section in that version no longer exists and is left out.';

                continue;
            }
            if (Snapshot::same(['v' => $value], ['v' => $now[$key] ?? null])) {
                continue;
            }
            [$clean, $warnings] = $this->clean($key, $value);
            $plan['warnings'] = array_merge($plan['warnings'], $warnings);
            $plan['fields'][$key] = [
                'label' => $this->label($key, $value),
                'current' => $this->show($key, $now[$key] ?? null),
                'version' => $this->show($key, $value),
                'value' => $clean,
            ];
        }

        $plan['warnings'] = array_values(array_unique($plan['warnings']));
        if (isset($plan['fields']['slug']) || ($plan['trashed'] && isset($now['slug']))) {
            $slug = $plan['fields']['slug']['value'] ?? $now['slug'];
            $plan['slugTaken'] = $this->slugTaken($class, $slug, $plan['model']) ? $slug : null;
        }

        return $plan;
    }

    /**
     * Restore the chosen fields. Call inside a transaction (the admin request already is one).
     *
     * @param  array<int, string>  $keys
     * @return array<int, string> warnings about things that could not be put back
     */
    public function restore(ActivityLog $entry, string $version, array $keys, ?string $newSlug, Request $request): array
    {
        $plan = $this->plan($entry, $version);
        if ($plan['problem']) {
            throw ValidationException::withMessages(['restore' => $plan['problem']]);
        }

        $chosen = array_intersect_key($plan['fields'], array_flip($keys));
        if (! $chosen && ! $plan['trashed']) {
            throw ValidationException::withMessages(['restore' => 'Tick at least one field to restore.']);
        }
        $values = array_map(fn ($field) => $field['value'], $chosen);

        $slugged = isset($values['slug']) || ($plan['trashed'] && $plan['slugTaken'] !== null);
        if ($slugged && $plan['slugTaken'] !== null) {
            $newSlug = Str::slug((string) $newSlug);
            if ($newSlug === '' || $this->slugTaken($entry->subject_model, $newSlug, $plan['model'])) {
                throw ValidationException::withMessages(['new_slug' => "The address \"{$plan['slugTaken']}\" is now used by something else. Enter a different, unused address."]);
            }
            $values['slug'] = $newSlug;
        }

        $model = $plan['model'];
        if ($plan['trashed']) {
            $model->restore();
        }
        if ($values) {
            $this->apply($entry->subject_model, $model, $values, $request);
        }

        // Only warn about what was actually restored.
        return array_values(array_unique(array_merge(...array_values(array_map(
            fn ($key) => $this->clean($key, ($this->fields($entry->subject_model, $version === 'after' ? $entry->after_state : $entry->before_state))[$key] ?? null)[1],
            array_keys($chosen),
        )) ?: [[]])));
    }

    /** Warnings about images or records an item points to that are no longer there. */
    public function missing(Model $model): array
    {
        $state = Snapshot::take($model);
        $warnings = [];
        foreach ($state['attributes'] + $state['relations'] as $key => $value) {
            if ($key !== 'sections') {
                array_push($warnings, ...$this->clean($key, $value)[1]);
            }
        }

        return array_values(array_unique(str_replace(
            ['in that version has been deleted', 'so it is left empty'],
            ['it uses has been deleted', 'so it is shown without it (restore the image from the Trash if it is still there)'],
            $warnings,
        )));
    }

    /** The tickable fields of a snapshot: key => value. */
    private function fields(string $class, array $state): array
    {
        $attributes = $state['attributes'] ?? [];
        $allowed = match (true) {
            $class === Setting::class => self::SETTINGS,
            $class === Package::class => array_keys($attributes),
            $class === Page::class => ['title', 'seo_title', 'meta_description', 'social_media_id', 'noindex', 'body'],
            $class === QuizStep::class => ['question', 'type', 'is_active', 'sort_order'],
            $class === Media::class => ['alt'],
            default => array_column($this->contentConfig($class)['fields'], 'name'),
        };
        $fields = array_intersect_key($attributes, array_flip($allowed));

        // The address of a tour type never changes.
        if ($class === TourType::class) {
            unset($fields['slug']);
        }

        foreach ($state['relations'] ?? [] as $name => $rows) {
            if ($name === 'sections') {
                foreach ($rows as $id => $section) {
                    $fields["section:{$id}"] = $section;
                }
            } else {
                $fields[$name] = $rows;
            }
        }

        return $fields;
    }

    /** Drop references to images and records that are gone, with a warning for each. */
    private function clean(string $key, mixed $value): array
    {
        $warnings = [];
        $label = $this->label($key, $value);
        $imageGone = function (mixed $id) use (&$warnings, $label): bool {
            if ($id && ! Media::whereKey($id)->exists()) {
                $warnings[] = "{$label}: an image in that version has been deleted, so it is left empty.";

                return true;
            }

            return false;
        };

        if (str_ends_with($key, 'media_id') && $imageGone($value)) {
            $value = null;
        }
        if (in_array($key, ['tour_type_id', 'destination_id'], true) && $value && ! ($key === 'tour_type_id' ? TourType::class : Destination::class)::whereKey($value)->exists()) {
            $warnings[] = "{$label}: the one it belonged to has been deleted, so it is left empty.";
            $value = null;
        }
        if ($key === 'gallery') {
            $value = array_values(array_filter($value ?? [], fn ($row) => ! $imageGone($row['media_id'] ?? null)));
        }
        if ($key === 'itinerary') {
            $value = array_map(fn ($row) => ['media_ids' => array_values(array_filter($row['media_ids'] ?? [], fn ($id) => ! $imageGone($id)))] + $row, $value ?? []);
        }
        if ($key === 'options') {
            $value = array_map(fn ($row) => $imageGone($row['media_id'] ?? null) ? ['media_id' => null] + $row : $row, $value ?? []);
        }
        if (str_starts_with($key, 'section:')) {
            $walk = function (array $data) use (&$walk, $imageGone): array {
                foreach ($data as $name => $item) {
                    $data[$name] = is_array($item) ? $walk($item) : ($name === 'image' && $imageGone($item) ? null : $item);
                }

                return $data;
            };
            $value['data'] = $walk($value['data'] ?? []);
        }

        return [$value, $warnings];
    }

    private function apply(string $class, ?Model $model, array $values, Request $request): void
    {
        match (true) {
            $class === Setting::class => app(SettingController::class)->update($this->request($request,
                array_merge(array_intersect_key(Setting::pluck('value', 'key')->all(), array_flip(self::SETTINGS)), $values))),
            $class === Package::class => $this->applyPackage($model, $values, $request),
            $class === Page::class => $this->applyPage($model, $values, $request),
            $class === QuizStep::class => $this->applyStep($model, $values, $request),
            $class === Media::class => $model->update($this->request($request, ['alt' => (string) ($values['alt'] ?? '')])->validate(['alt' => ['present', 'string', 'max:255']])),
            default => $this->applyContent($class, $model, $values, $request),
        };
    }

    private function applyPackage(Package $package, array $values, Request $request): void
    {
        $now = Snapshot::take($package);
        $merged = array_merge($this->fields(Package::class, $now), $values);
        // Anything already pointing at something deleted is cleared the same way.
        foreach ($merged as $key => $value) {
            $merged[$key] = $this->clean($key, $value)[0];
        }

        foreach (PackageRequest::LISTS as $list) {
            $merged[$list] = implode("\n", $merged[$list] ?? []);
        }
        $merged['gallery'] = array_map(fn ($row) => ['alt' => filled($row['alt'] ?? null) ? $row['alt'] : 'Photo'] + $row, $merged['gallery'] ?? []);

        $form = PackageRequest::createFrom($this->request($request, $merged + ['form_complete' => '1']), new PackageRequest);
        $form->setContainer(app())->setRedirector(app('redirect'));
        $form->setUserResolver($request->getUserResolver());
        $form->setRouteResolver(fn () => new class($package)
        {
            public function __construct(private Package $package) {}

            public function parameter(string $name, mixed $default = null): mixed
            {
                return $name === 'package' ? $this->package : $default;
            }
        });
        $form->validateResolved();

        app(PackageController::class)->save($form, $package);
    }

    private function applyPage(Page $page, array $values, Request $request): void
    {
        $page->load('sections');
        $now = $this->fields(Page::class, Snapshot::take($page));
        $merged = array_merge($now, $values);

        $sections = [];
        foreach ($merged as $key => $section) {
            if (str_starts_with($key, 'section:') && isset($values[$key])) {
                $sections[substr($key, 8)] = ['data' => $section['data'], 'is_active' => $section['is_active'] ? '1' : '0', 'sort_order' => $section['sort_order']];
            }
        }

        $input = array_intersect_key($merged, array_flip(['title', 'seo_title', 'meta_description', 'social_media_id', 'noindex', 'body']));
        app(PageController::class)->update($this->request($request, $input + ['form_complete' => '1', 'sections' => $sections]), $page);
    }

    private function applyStep(QuizStep $step, array $values, Request $request): void
    {
        $quiz = app(QuizController::class);
        $merged = array_merge($this->fields(QuizStep::class, Snapshot::take($step)), $values);

        $data = $quiz->step($this->request($request, ['step' => $merged]), 'step');
        $step->update($data + ['is_active' => (bool) $merged['is_active'], 'sort_order' => (int) $merged['sort_order']]);

        if (! isset($values['options'])) {
            return;
        }

        $keep = [];
        foreach ($values['options'] as $row) {
            $option = QuizOption::withTrashed()->where('quiz_step_id', $step->id)->find($row['id']);
            if (! $option) {
                continue; // deleted permanently
            }
            $option->trashed() && $option->restore();
            $checked = $quiz->option($this->request($request, ['option' => $row]), 'option');
            $option->update($checked + ['is_active' => (bool) $row['is_active'], 'sort_order' => (int) $row['sort_order']]);
            $keep[] = $option->id;
        }
        // Options added since then go to the Trash.
        $step->options()->whereKeyNot($keep)->get()->each->delete();
    }

    private function applyContent(string $class, Model $record, array $values, Request $request): void
    {
        $controller = app(ContentController::class);
        $config = $this->contentConfig($class);
        $merged = array_merge($this->fields($class, Snapshot::take($record)), $values);
        foreach ($merged as $key => $value) {
            $merged[$key] = $this->clean($key, $value)[0];
        }
        if (! empty($merged['published_on'])) {
            $merged['published_on'] = substr($merged['published_on'], 0, 10);
        }

        $controller->save($this->request($request, $merged), $config, $record);
    }

    private function contentConfig(string $class): array
    {
        return collect(ContentTypes::all())->firstWhere('model', $class) ?? ['fields' => []];
    }

    private function slugTaken(string $class, ?string $slug, ?Model $model): bool
    {
        if (blank($slug)) {
            return false;
        }
        $query = method_exists($class, 'withTrashed') ? $class::withTrashed() : $class::query();
        $taken = $query->where('slug', $slug)->whereKeyNot($model?->getKey())->exists();
        $other = $this->contentConfig($class)['fields'];
        $notIn = collect($other)->firstWhere('name', 'slug')['not_in'] ?? null;

        return $taken || ($notIn && $notIn::where('slug', $slug)->exists());
    }

    /** A form post as the controllers expect it. */
    private function request(Request $from, array $data): Request
    {
        $request = Request::create($from->url(), 'PUT', $data, server: $from->server->all());
        $request->setUserResolver($from->getUserResolver());
        if ($from->hasSession()) {
            $request->setLaravelSession($from->session());
        }

        return $request;
    }

    private function label(string $key, mixed $value): string
    {
        if (str_starts_with($key, 'section:')) {
            return 'Section “'.($value['key'] ?? substr($key, 8)).'”';
        }

        return match ($key) {
            'faqs' => 'Questions and answers',
            'alt' => 'Description',
            default => Str::headline(preg_replace('/_media_id$|_id$/', '', $key) ?: $key).(str_ends_with($key, 'media_id') ? ' image' : ''),
        };
    }

    /** A value as readable text for the side-by-side view. */
    private function show(string $key, mixed $value): ?string
    {
        if ($value === null || $value === '' || $value === []) {
            return null;
        }
        if (str_ends_with($key, 'media_id')) {
            return $this->image($value);
        }
        if (in_array($key, ['tour_type_id', 'destination_id'], true)) {
            return ($key === 'tour_type_id' ? TourType::class : Destination::class)::find($value)?->name ?? "(deleted record #{$value})";
        }
        if (is_bool($value) || preg_match('/^(is_|noindex)/', $key)) {
            return $value ? 'Yes' : 'No';
        }
        if (! is_array($value)) {
            return (string) $value;
        }

        return collect($this->lines($value, in_array($key, self::LISTS, true)))->implode("\n");
    }

    private function lines(array $value, bool $numbered, string $indent = ''): array
    {
        $lines = [];
        $position = 0;
        foreach ($value as $name => $item) {
            if (in_array($name, ['id', 'sort_order'], true)) {
                continue;
            }
            $label = is_int($name) ? (++$position).'.' : Str::headline($name).':';
            if ($name === 'media_id') {
                $lines[] = $indent.'Image: '.($item ? $this->image($item) : '(none)');
            } elseif ($name === 'media_ids') {
                $lines[] = $indent.'Images: '.(collect($item)->map(fn ($id) => $this->image($id))->implode(', ') ?: '(none)');
            } elseif (is_array($item)) {
                $lines[] = $indent.$label;
                array_push($lines, ...$this->lines($item, $numbered, $indent.'    '));
            } else {
                $text = is_bool($item) ? ($item ? 'Yes' : 'No') : (string) $item;
                $lines[] = $indent.$label.' '.$text;
            }
        }

        return $lines;
    }

    private function image(mixed $id): string
    {
        $media = Media::withTrashed()->find($id);

        return match (true) {
            ! $media => "(missing image #{$id})",
            $media->trashed() => "(deleted image #{$id}: {$media->alt})",
            default => "#{$id} ".($media->alt ?: $media->source ?: 'image'),
        };
    }
}

<?php

namespace App\Support\Audit;

use App\Models\ActivityLog;
use App\Models\AdminDraft;
use App\Models\QuizOption;
use App\Models\Setting;
use App\Support\Versioning\Snapshot;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * The admin History log. Every Eloquent create, update and delete made during a signed-in admin
 * request is noted in memory (AppServiceProvider listens for them), then written as one insert
 * after the response is sent (RecordAdminActivity). Nothing needs adding for new models.
 *
 * For versioned content (App\Support\Versioning\Snapshot) a full copy is also kept from before the
 * first write and after the last one, so an entry can be restored. It all happens in the same
 * database transaction as the change (see RecordAdminActivity).
 *
 * Rows that belong to another row (a foreign key that deletes with its owner, such as itinerary
 * days, page sections or survey options) are shown as changes to that owner, so one save of a
 * package is one entry. Rows keyed by name (settings) are shown together as one entry.
 */
class ActivityRecorder
{
    /** Never worth showing. */
    private const SKIP = ['id', 'created_at', 'updated_at', 'remember_token', 'last_login_at', 'two_factor_last_step', 'two_factor_confirmed_at', 'deleted_at'];

    /** Field or setting names whose values are never stored. */
    public const SECRET = '/password|secret|token|api_key|sheets_url|recovery|credential|recaptcha_site_key|login_path/i';

    /** Owners that are shared libraries, not parents. */
    private const NOT_OWNERS = ['media', 'admin_users'];

    private const MAX_VALUE = 2000;

    private bool $active = false;

    private ?Authenticatable $user = null;

    private ?string $route = null;

    private ?string $method = null;

    private array $events = [];

    private array $owners = [];

    private ?array $models = null;

    /** "class:id" => the item as it was before this request first wrote to it. */
    private array $before = [];

    /** Setting name => value before this request. */
    private array $settings = [];

    /** Set for restores and permanent deletes, which are named as such. */
    private ?string $verb = null;

    public function start(?Authenticatable $user, ?string $route, ?string $method): void
    {
        $this->active = $user !== null;
        $this->user = $user;
        $this->route = $route;
        $this->method = $method;
        $this->events = [];
        $this->before = [];
        $this->settings = [];
        $this->verb = null;
    }

    public function discard(): void
    {
        $this->active = false;
        $this->events = [];
        $this->before = [];
        $this->settings = [];
        $this->verb = null;
    }

    /** Name this request's entries "restored" or "purged" instead of updated or deleted. */
    public function as(string $verb): void
    {
        $this->verb = $verb;
    }

    /** Called before a row is written: keep a copy of what it, or the item it belongs to, looks like now. */
    public function capture(Model $model): void
    {
        if (! $this->active || $model instanceof ActivityLog || $model instanceof AdminDraft) {
            return;
        }

        if ($model instanceof Setting) {
            $name = (string) $model->getKey();
            if (! array_key_exists($name, $this->settings)) {
                $this->settings[$name] = $model->exists ? $model->getRawOriginal('value') : null;
            }

            return;
        }

        $owner = $this->owner($model);
        [$class, $id] = $owner ? [$owner['class'], $owner['id']] : [get_class($model), $model->getKey()];

        if ($id === null || ! in_array($class, Snapshot::VERSIONED, true) || array_key_exists("{$class}:{$id}", $this->before)) {
            return;
        }

        $item = Snapshot::find($class, $id);
        $this->before["{$class}:{$id}"] = $item ? Snapshot::take($item) : null;
    }

    /** Called for eloquent.created / updated / deleted while an admin request is being handled. */
    public function record(string $action, Model $model): void
    {
        if (! $this->active || $model instanceof ActivityLog || $model instanceof AdminDraft) {
            return;
        }

        $event = ['action' => $action, 'model' => $model, 'attributes' => $model->getAttributes(), 'before' => [], 'after' => []];

        if ($action === 'updated') {
            foreach (array_keys($model->getChanges()) as $field) {
                if (! in_array($field, self::SKIP, true)) {
                    $event['before'][$field] = $model->getRawOriginal($field);
                    $event['after'][$field] = $model->getAttributes()[$field] ?? null;
                }
            }
            // Coming out of the Trash changes only deleted_at, but must still be listed.
            if ($this->verb === 'restored' && $model->wasChanged('deleted_at')) {
                $event['before']['trash'] = 'In the Trash';
                $event['after']['trash'] = 'Restored';
            }
            if (! $event['after']) {
                return;
            }
        }

        $this->events[] = $event;
    }

    /** Write the entries. Run inside the change's own transaction: if this fails, the change is undone. */
    public function flush(): void
    {
        if (! $this->active || ! $this->events) {
            $this->discard();

            return;
        }

        try {
            $rows = [];
            foreach ($this->entries() as $key => $entry) {
                [$model, $before, $after] = $this->states($key, $entry);

                // The new name is only for content, not for anything else the same request touched.
                $verb = $model !== null || str_starts_with($key, QuizOption::class) ? $this->verb : null;

                if ($entry['action'] === 'updated' && $verb === null) {
                    // Saved with nothing changed.
                    // Settings leave secrets out of their copies, so only the list of changes can tell.
                    if ($model !== null && $model !== Setting::class ? Snapshot::same($before, $after) : ! $entry['changes']) {
                        continue;
                    }
                    $entry['changes'] = $entry['changes'] ?: [['Order', 'Previous order', 'New order']];
                }

                $action = $verb !== null && in_array($entry['action'], ['updated', 'deleted'], true) ? $verb : $entry['action'];

                $rows[] = [
                    'admin_user_id' => $this->user?->getAuthIdentifier(),
                    'user_name' => $this->user->name ?? 'Unknown',
                    'user_email' => $this->user->email ?? null,
                    'user_role' => $this->user->role ?? null,
                    'action' => $action,
                    'subject_type' => $entry['type'],
                    'subject_model' => $model,
                    'subject_id' => $entry['id'] !== null ? (string) $entry['id'] : null,
                    'subject_label' => Str::limit($entry['label'], 250),
                    'changes' => $entry['changes'] ? $this->json($entry['changes']) : null,
                    'before_state' => $before !== null ? $this->json($before) : null,
                    'after_state' => $after !== null ? $this->json($after) : null,
                    'route' => $this->route,
                    'created_at' => now(),
                ];
            }

            if ($rows) {
                ActivityLog::insert($rows);
            }
        } finally {
            $this->discard();
        }
    }

    /** [model class, before, after] for an entry that can be restored; nulls otherwise. */
    private function states(string $key, array $entry): array
    {
        if ($key === 'keyed:'.(new Setting)->getTable()) {
            $before = $after = [];
            foreach ($this->settings as $name => $old) {
                $new = Setting::find($name)?->value;
                // Secrets are never copied into History.
                if (preg_match(self::SECRET, $name) || $this->encrypted($old) || $this->encrypted($new)) {
                    continue;
                }
                $before[$name] = $old;
                $after[$name] = $new;
            }

            return [Setting::class, ['attributes' => $before, 'relations' => []], ['attributes' => $after, 'relations' => []]];
        }

        $class = Str::before($key, ':');
        if (! in_array($class, Snapshot::VERSIONED, true)) {
            return [null, null, null];
        }

        $new = in_array($entry['action'], ['created', 'duplicated'], true);
        $item = $entry['action'] === 'deleted' ? null : Snapshot::find($class, Str::after($key, ':'));

        return [$class, $new ? null : ($this->before[$key] ?? null), $item ? Snapshot::take($item) : null];
    }

    private function json(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }

    /** Turn the request's raw events into History entries. */
    private function entries(): array
    {
        $entries = [];
        $children = [];

        foreach ($this->events as $event) {
            $model = $event['model'];

            // Settings and similar rows keyed by name: one entry for the whole save.
            if (! $model->getIncrementing() && $model->getKeyType() === 'string') {
                $entry = &$this->entry($entries, 'keyed:'.$model->getTable(), 'updated', $this->area(), null, $this->area());
                $name = (string) $model->getKey();
                [$old, $new] = match ($event['action']) {
                    'created' => [null, $event['attributes']['value'] ?? null],
                    'deleted' => [$event['attributes']['value'] ?? null, null],
                    default => [$event['before']['value'] ?? null, $event['after']['value'] ?? null],
                };
                $this->change($entry, Str::headline($name), $old, $new, $name);
                unset($entry);

                continue;
            }

            // Deleted for good, a survey option is listed as itself, not as a change to its question.
            if ($this->verb !== 'purged' && $owner = $this->owner($model)) {
                $children[] = $event + ['owner' => $owner];

                continue;
            }

            $key = get_class($model).':'.$model->getKey();
            $action = $event['action'] === 'created' && $this->method === 'duplicate' && ! $this->hasAction($entries, 'duplicated')
                ? 'duplicated' : $event['action'];
            $entry = &$this->entry($entries, $key, $action, $this->type($model), $model->getKey(), $this->label($model, $event['attributes']));
            if ($event['action'] === 'deleted') {
                $entry['action'] = 'deleted';
                $entry['changes'] = [];
            } elseif ($event['action'] === 'updated' && $entry['action'] === 'updated') {
                // A row created or copied in this same request is shown as that, without its first edits.
                foreach ($this->diff($event['before'], $event['after']) as $change) {
                    $this->change($entry, ...$change);
                }
            }
            unset($entry);
        }

        $this->foldChildren($entries, $children);

        return $entries;
    }

    /** Child rows become changes on their owner's entry. */
    private function foldChildren(array &$entries, array $children): void
    {
        $groups = [];
        foreach ($children as $child) {
            $groups[get_class($child['model']).'|'.$child['owner']['class'].':'.$child['owner']['id']][] = $child;
        }

        foreach ($groups as $group) {
            $owner = $group[0]['owner'];
            $key = $owner['class'].':'.$owner['id'];

            // A new or copied owner: its rows are part of it; a deleted one takes its rows with it.
            if (isset($entries[$key]) && $entries[$key]['action'] !== 'updated') {
                continue;
            }

            $ownerModel = Snapshot::find($owner['class'], $owner['id']);
            if (! $ownerModel) {
                continue;
            }
            $entry = &$this->entry($entries, $key, 'updated', $this->type($ownerModel), $ownerModel->getKey(), $this->label($ownerModel, $ownerModel->getAttributes()));
            $childType = $this->type($group[0]['model']);
            $skip = [$owner['column'], 'sort_order'];

            $removed = array_values(array_filter($group, fn ($e) => $e['action'] === 'deleted'));
            $added = array_values(array_filter($group, fn ($e) => $e['action'] === 'created'));

            if ($removed && $added) {
                // The form replaced every row: compare them by position.
                $order = fn ($e) => $e['attributes']['sort_order'] ?? 0;
                usort($removed, fn ($a, $b) => $order($a) <=> $order($b));
                usort($added, fn ($a, $b) => $order($a) <=> $order($b));
                for ($i = 0; $i < max(count($removed), count($added)); $i++) {
                    $prefix = $childType.' '.($i + 1);
                    $old = isset($removed[$i]) ? array_diff_key($removed[$i]['attributes'], array_flip([...$skip, ...self::SKIP])) : null;
                    $new = isset($added[$i]) ? array_diff_key($added[$i]['attributes'], array_flip([...$skip, ...self::SKIP])) : null;
                    if ($old === null || $new === null) {
                        $this->change($entry, $prefix, $old ? $this->label($removed[$i]['model'], $old) : null, $new ? $this->label($added[$i]['model'], $new) : null);

                        continue;
                    }
                    foreach ($this->diff($old, $new, $prefix) as $change) {
                        $this->change($entry, ...$change);
                    }
                }
            } else {
                foreach ($group as $event) {
                    $label = $this->label($event['model'], $event['attributes']);
                    if ($event['action'] === 'created') {
                        $this->change($entry, $childType.' added', null, $label);
                    } elseif ($event['action'] === 'deleted') {
                        $this->change($entry, $childType.' removed', $label, null);
                    } else {
                        $diff = $this->diff(array_diff_key($event['before'], array_flip($skip)), array_diff_key($event['after'], array_flip($skip)), $childType.' “'.$label.'”');
                        foreach ($diff as $change) {
                            $this->change($entry, ...$change);
                        }
                    }
                }
            }
            unset($entry);
        }
    }

    private function &entry(array &$entries, string $key, string $action, string $type, mixed $id, string $label): array
    {
        $entries[$key] ??= ['action' => $action, 'type' => $type, 'id' => $id, 'label' => $label, 'changes' => []];

        return $entries[$key];
    }

    private function hasAction(array $entries, string $action): bool
    {
        return in_array($action, array_column($entries, 'action'), true);
    }

    private function change(array &$entry, string $field, mixed $old, mixed $new, ?string $name = null): void
    {
        if (preg_match(self::SECRET, $name ?? $field) || $this->encrypted($old) || $this->encrypted($new)) {
            [$old, $new] = [filled($old) ? '(value hidden)' : null, filled($new) ? 'changed (value hidden)' : null];
        }
        $entry['changes'][] = [$field, $this->text($old), $this->text($new)];
    }

    /** Field-by-field differences; JSON fields are compared key by key. */
    private function diff(array $before, array $after, string $prefix = ''): array
    {
        $old = $this->flatten($before);
        $new = $this->flatten($after);
        $changes = [];
        foreach (array_unique([...array_keys($old), ...array_keys($new)]) as $path) {
            $field = explode(' › ', $path)[0];
            if (in_array($field, self::SKIP, true) || ($old[$path] ?? null) === ($new[$path] ?? null)) {
                continue;
            }
            $label = collect(explode(' › ', $path))->map(fn ($part) => is_numeric($part) ? $part : Str::headline($part))->implode(' › ');
            $changes[] = [trim($prefix.($prefix ? ' › ' : '').$label), $old[$path] ?? null, $new[$path] ?? null, $path];
        }

        return $changes;
    }

    /** ['data' => '{"heading":"Hi"}'] -> ['data › heading' => 'Hi']; lists of plain values become lines. */
    private function flatten(array $values, string $prefix = ''): array
    {
        $flat = [];
        foreach ($values as $key => $value) {
            $path = $prefix === '' ? (string) $key : $prefix.' › '.(is_int($key) ? $key + 1 : $key);
            if (is_string($value) && preg_match('/^\s*[\[{]/', $value) && is_array($decoded = json_decode($value, true))) {
                $value = $decoded;
            }
            if (is_array($value) && array_is_list($value) && ! array_filter($value, 'is_array')) {
                $flat[$path] = $value ? implode("\n", array_map(fn ($v) => is_bool($v) ? ($v ? 'Yes' : 'No') : (string) $v, $value)) : null;
            } elseif (is_array($value)) {
                $flat += $this->flatten($value, $path) ?: [$path => null];
            } else {
                $flat[$path] = $this->scalar((string) $key, $value);
            }
        }

        return $flat;
    }

    private function scalar(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_bool($value) || (preg_match('/^(is_|has_|show_|noindex)/', $field) && in_array((string) $value, ['0', '1'], true))) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 'Yes' : 'No';
        }

        return (string) $value;
    }

    private function text(mixed $value): ?string
    {
        return $value === null ? null : Str::limit((string) $value, self::MAX_VALUE);
    }

    private function encrypted(mixed $value): bool
    {
        return is_string($value) && str_starts_with($value, 'eyJpdiI6');
    }

    /** "Package", "Itinerary Day", "Page Section". */
    private function type(Model $model): string
    {
        return Str::headline(class_basename($model));
    }

    /** The name staff know the row by. */
    private function label(Model $model, array $attributes): string
    {
        if (filled($attributes['first_name'] ?? null) || filled($attributes['last_name'] ?? null)) {
            return trim(($attributes['first_name'] ?? '').' '.($attributes['last_name'] ?? ''));
        }
        foreach (['title', 'name', 'label', 'question', 'heading', 'key', 'alt', 'slug', 'email', 'source', 'body'] as $field) {
            if (filled($attributes[$field] ?? null) && is_string($attributes[$field])) {
                return Str::limit(trim(strip_tags($attributes[$field])), 80);
            }
        }

        return '#'.($model->getKey() ?? '?');
    }

    /** Where the save came from: "Site settings", "reCAPTCHA"... */
    private function area(): string
    {
        $section = explode('.', (string) $this->route)[1] ?? 'settings';

        return ['settings' => 'Site settings', 'recaptcha' => 'reCAPTCHA', 'ghl' => 'GHL Integration', 'sheets' => 'Google Sheets', 'history' => 'Site settings'][$section]
            ?? Str::headline($section);
    }

    /** The row this one belongs to: a foreign key that is deleted together with its owner. */
    private function owner(Model $model): ?array
    {
        $table = $model->getTable();
        // Reading the table structure is slow on MariaDB, and it only changes with a migration.
        $this->owners[$table] ??= Cache::remember('history.owners.'.$table, now()->addDay(), fn () => collect(rescue(fn () => Schema::getForeignKeys($table), [], false))
            ->filter(fn ($fk) => strtolower($fk['on_delete'] ?? '') === 'cascade' && ! in_array($fk['foreign_table'], self::NOT_OWNERS, true))
            ->map(fn ($fk) => ['column' => $fk['columns'][0], 'class' => $this->modelFor($fk['foreign_table'])])
            ->filter(fn ($fk) => $fk['class'])
            ->values()->all());

        foreach ($this->owners[$table] as $fk) {
            $id = $model->getAttributes()[$fk['column']] ?? $model->getRawOriginal($fk['column']);
            if ($id !== null) {
                return $fk + ['id' => $id];
            }
        }

        return null;
    }

    private function modelFor(string $table): ?string
    {
        $this->models ??= collect(File::files(app_path('Models')))
            ->map(fn ($file) => 'App\\Models\\'.$file->getFilenameWithoutExtension())
            ->filter(fn ($class) => is_subclass_of($class, Model::class))
            ->mapWithKeys(fn ($class) => [(new $class)->getTable() => $class])
            ->all();

        return $this->models[$table] ?? null;
    }
}

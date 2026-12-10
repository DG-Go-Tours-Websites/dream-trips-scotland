<?php

namespace App\Support\Versioning;

use App\Models\Media;
use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Deleted content waits here. It is removed for good by an Admin, or automatically after KEEP_DAYS. */
class Trash
{
    public const KEEP_DAYS = 60;

    /** @return array<int, array{type: string, kind: string, model: Model, label: string, note: ?string}> */
    public static function items(): array
    {
        $items = [];
        foreach (Snapshot::TRASHABLE as $type => [$class, $kind]) {
            foreach ($class::onlyTrashed()->latest('deleted_at')->get() as $model) {
                $items[] = ['type' => $type, 'kind' => $kind, 'model' => $model, 'label' => self::label($model), 'note' => self::note($model)];
            }
        }
        usort($items, fn ($a, $b) => $b['model']->deleted_at <=> $a['model']->deleted_at);

        return $items;
    }

    public static function label(Model $model): string
    {
        foreach (['title', 'name', 'label', 'question', 'alt', 'slug', 'source'] as $field) {
            if (filled($model->getAttributes()[$field] ?? null)) {
                return Str::limit(trim(strip_tags($model->getAttributes()[$field])), 80);
            }
        }

        return '#'.$model->getKey();
    }

    /** Why this item cannot simply be restored, if it cannot. */
    public static function note(Model $model): ?string
    {
        return $model instanceof QuizOption && ! QuizStep::whereKey($model->quiz_step_id)->exists()
            ? 'Its survey question is also in the Trash. Restore the question first.'
            : null;
    }

    /** Remove for good. Run inside a transaction: image files go only once it has been committed. */
    public static function purge(Model $model): void
    {
        if ($model instanceof Media && $model->directory) {
            $directory = $model->directory;
            // Two records can share one folder when the same file was added twice.
            if (! Media::withTrashed()->where('directory', $directory)->whereKeyNot($model->getKey())->exists()) {
                DB::afterCommit(fn () => Storage::disk('public')->deleteDirectory($directory));
            }
        }

        $model->forceDelete();
    }
}

<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** Moves one record up or down among its neighbours and renumbers their sort order 1, 2, 3… */
class Ordering
{
    public static function move(Builder $siblings, Model $record, string $direction): void
    {
        $ordered = $siblings->orderBy('sort_order')->orderBy('id')->get()->values();
        $from = $ordered->search(fn (Model $row) => $row->is($record));
        $to = $from + ($direction === 'up' ? -1 : 1);

        if ($from === false || $to < 0 || $to >= $ordered->count()) {
            return;
        }

        $moving = $ordered->all();
        [$moving[$from], $moving[$to]] = [$moving[$to], $moving[$from]];

        DB::transaction(function () use ($moving) {
            foreach ($moving as $position => $row) {
                $row->forceFill(['sort_order' => $position + 1])->save();
            }
        });
    }
}

<?php

namespace App\Console\Commands;

use App\Support\Audit\ActivityRecorder;
use App\Support\Versioning\Snapshot;
use App\Support\Versioning\Trash;
use Illuminate\Auth\GenericUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Scheduled daily (routes/console.php): removes what has been in the Trash too long. Enquiries are never touched. */
class PurgeTrash extends Command
{
    protected $signature = 'trash:purge';

    protected $description = 'Delete permanently what has been in the Trash for more than '.Trash::KEEP_DAYS.' days';

    public function handle(ActivityRecorder $recorder): int
    {
        $before = now()->subDays(Trash::KEEP_DAYS);
        $count = 0;

        foreach (Snapshot::TRASHABLE as [$class]) {
            foreach ($class::onlyTrashed()->where('deleted_at', '<', $before)->pluck('id') as $id) {
                DB::transaction(function () use ($recorder, $class, $id, &$count) {
                    // Gone already when its owner was purged first.
                    if (! $model = $class::onlyTrashed()->find($id)) {
                        return;
                    }
                    $recorder->start(new GenericUser(['id' => null, 'name' => 'System', 'email' => null, 'role' => null]), 'trash.purge', 'purge');
                    $recorder->as('purged');
                    Trash::purge($model);
                    $recorder->flush();
                    $count++;
                });
            }
        }

        $this->info("Deleted permanently: {$count}.");

        return self::SUCCESS;
    }
}

<?php

namespace App\Jobs;

use App\Models\Enquiry;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlSync;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Retried with increasing delays on a real queue. A failure never affects the saved enquiry. */
class SyncEnquiryToGhl implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(public Enquiry $enquiry) {}

    public function backoff(): array
    {
        return [60, 300, 900, 3600];
    }

    public function handle(GhlClient $client, GhlSync $sync): void
    {
        if (! $client->enabled()) {
            return;
        }

        try {
            $sync->sync($this->enquiry);
        } catch (Throwable $e) {
            $this->enquiry->forceFill(['ghl_status' => 'failed', 'ghl_error' => mb_substr($e->getMessage(), 0, 500)])->save();
            Log::warning('GoHighLevel sync failed.', ['enquiry' => $this->enquiry->id, 'error' => $e->getMessage()]);

            if ($this->job && config('queue.default') !== 'sync') {
                throw $e;
            }
        }
    }
}

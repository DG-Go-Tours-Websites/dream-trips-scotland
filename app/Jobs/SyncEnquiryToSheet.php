<?php

namespace App\Jobs;

use App\Models\Enquiry;
use App\Services\Sheets\SheetRow;
use App\Services\Sheets\SheetsClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Adds (or updates) one enquiry's row in the Google Sheet. A failure never affects the saved enquiry. */
class SyncEnquiryToSheet implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(public Enquiry $enquiry) {}

    public function backoff(): array
    {
        return [60, 300, 900, 3600];
    }

    public function handle(SheetsClient $sheets): void
    {
        if (! $sheets->enabled()) {
            return;
        }

        try {
            $sheets->send([SheetRow::for($this->enquiry)]);
            $this->enquiry->forceFill(['sheet_status' => 'synced', 'sheet_error' => null, 'sheet_synced_at' => now()])->save();
        } catch (Throwable $e) {
            $this->enquiry->forceFill(['sheet_status' => 'failed', 'sheet_error' => mb_substr($e->getMessage(), 0, 500)])->save();
            Log::warning('Google Sheet sync failed.', ['enquiry' => $this->enquiry->id, 'error' => $e->getMessage()]);

            if ($this->job && config('queue.default') !== 'sync') {
                throw $e;
            }
        }
    }
}

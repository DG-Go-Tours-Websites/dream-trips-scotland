<?php

namespace App\Jobs;

use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Emails a new enquiry to the staff addresses in the site settings. */
class SendEnquiryNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public function __construct(public Enquiry $enquiry) {}

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(): void
    {
        $recipients = array_values(array_filter(
            preg_split('/[\s,;]+/', (string) site('notification_emails')),
            fn ($address) => filter_var($address, FILTER_VALIDATE_EMAIL),
        ));

        if (! $recipients) {
            logger()->warning('Enquiry saved but no notification email addresses are set.', ['enquiry' => $this->enquiry->id]);

            return;
        }

        try {
            Mail::to($recipients)->send(new NewEnquiry($this->enquiry));
        } catch (Throwable $e) {
            // On a real queue the job is retried; otherwise record the failure and carry on.
            if ($this->job && config('queue.default') !== 'sync') {
                throw $e;
            }
            report($e);
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Console\Command;
use Throwable;

class GhlTest extends Command
{
    protected $signature = 'ghl:test {--keep : Leave the test contact in GoHighLevel}';

    protected $description = 'Check the GoHighLevel connection with a labelled test contact';

    public function handle(GhlClient $client): int
    {
        if (! $client->enabled()) {
            $this->error('GoHighLevel is off: set GHL_API_TOKEN and GHL_LOCATION_ID in .env, then run "php artisan config:clear".');

            return self::FAILURE;
        }

        try {
            $this->info('Sub-account: '.($client->location()['name'] ?? $client->locationId()));

            $missing = array_diff(array_keys(GhlFields::definitions()), array_keys($client->fieldIds(fresh: true)));
            $this->line($missing ? count($missing).' custom field(s) missing: run "php artisan ghl:setup".' : 'All custom fields exist.');

            $id = $client->upsertContact([
                'firstName' => 'TEST',
                'lastName' => 'Website integration (safe to delete)',
                'email' => 'website-integration-test@example.com',
                'source' => 'Website integration test',
            ]);
            $client->addTags($id, ['website-test']);
            $this->info("Test contact saved: {$id}");
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if ($this->option('keep')) {
            return self::SUCCESS;
        }

        try {
            $client->deleteContact($id);
            $this->info('Test contact removed.');
        } catch (Throwable $e) {
            $this->warn('The test contact could not be removed; delete it by hand. '.$e->getMessage());
        }

        return self::SUCCESS;
    }
}

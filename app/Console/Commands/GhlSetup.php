<?php

namespace App\Console\Commands;

use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Console\Command;
use Throwable;

class GhlSetup extends Command
{
    protected $signature = 'ghl:setup';

    protected $description = 'Create any GoHighLevel custom fields the website needs (safe to run again)';

    public function handle(GhlClient $client): int
    {
        if (! $client->enabled()) {
            $this->error('GoHighLevel is off: set GHL_API_TOKEN and GHL_LOCATION_ID in .env, then run "php artisan config:clear".');

            return self::FAILURE;
        }

        try {
            $existing = $client->fieldIds(fresh: true);
            $this->line(count($existing).' custom field(s) already in this sub-account.');

            $created = 0;
            foreach (GhlFields::definitions() as $name => $type) {
                if (isset($existing[$name])) {
                    continue;
                }
                $client->createCustomField($name, $type);
                $this->line("Created: {$name} ({$type})");
                $created++;
            }

            $client->fieldIds(fresh: true);
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            $this->line('Check the token, the location id and the token scopes (see docs/reference/GHL_INTEGRATION.md).');

            return self::FAILURE;
        }

        $this->info($created ? "Done. Created {$created} field(s)." : 'Done. Nothing to create.');

        return self::SUCCESS;
    }
}

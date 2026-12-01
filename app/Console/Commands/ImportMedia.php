<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Services\MediaLibrary;
use Illuminate\Console\Command;
use Throwable;

class ImportMedia extends Command
{
    protected $signature = 'media:import {--list : Only list the images still missing}';

    protected $description = 'Fill placeholder images from storage/app/import/uploads (a copy of wp-content/uploads)';

    public function handle(MediaLibrary $library): int
    {
        ini_set('memory_limit', '512M');

        $placeholders = Media::where('is_placeholder', true)->whereNotNull('source')->orderBy('source')->get();
        $filled = 0;

        foreach ($placeholders as $media) {
            if ($this->option('list')) {
                $this->line($media->source);

                continue;
            }

            if ($file = $library->find($media->source)) {
                try {
                    $library->ingest($file, $media->alt, $media->source, $media);
                    $filled++;
                } catch (Throwable $e) {
                    $this->warn("{$media->source}: {$e->getMessage()}");
                }
            }
        }

        $this->info("Imported {$filled} image(s). Still missing: ".($placeholders->count() - $filled).'.');

        return self::SUCCESS;
    }
}

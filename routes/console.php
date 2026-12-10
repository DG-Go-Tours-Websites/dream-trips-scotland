<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Needs the server cron job that runs "schedule:run" every minute (docs/reference/DEPLOYMENT.md).
Schedule::command('trash:purge')->dailyAt('02:30');

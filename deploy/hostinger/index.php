<?php

/*
 * Front controller published to public_html on Hostinger. The application itself lives
 * outside the web root, in ~/apps/dream-trips-scotland, so .env and code are never served.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// public_html -> domain folder -> domains -> home folder
$app_path = dirname(__DIR__, 3).'/apps/dream-trips-scotland';

if (file_exists($maintenance = $app_path.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $app_path.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $app_path.'/bootstrap/app.php';

// Assets are read from this folder, not from the application's own "public" folder.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());

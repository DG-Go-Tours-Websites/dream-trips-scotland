<?php

/*
 * Fallback web server for local Windows use if "php artisan serve" fails:
 *   php -S 127.0.0.1:8000 -t public server.php
 * Not used in production.
 */
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

// Let PHP serve real files (CSS, JavaScript, images) from the public folder.
if ($path !== '/' && is_file(__DIR__.'/public'.$path)) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';

require __DIR__.'/public/index.php';

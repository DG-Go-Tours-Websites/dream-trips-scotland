<?php

use App\Support\Site;

if (! function_exists('site')) {
    /** site() returns the settings object; site('phone') returns one value. */
    function site(?string $key = null, ?string $default = null): Site|string|null
    {
        $site = app(Site::class);

        return $key === null ? $site : $site->get($key, $default);
    }
}

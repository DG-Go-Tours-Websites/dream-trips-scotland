<?php

/*
 * Site configuration that comes from .env. Wording and contact details are NOT here:
 * they are stored in the "settings" table and edited in the admin.
 */
return [

    // true on preview servers: every page asks search engines not to index it.
    'noindex' => (bool) env('SITE_NOINDEX', false),

    'admin_seed' => [
        'email' => env('ADMIN_SEED_EMAIL'),
        'password' => env('ADMIN_SEED_PASSWORD'),
    ],

    // Country codes offered next to the phone field (ISO code => [label, dialling code]).
    'country_codes' => [
        'US' => ['United States +1', '+1'],
        'CA' => ['Canada +1', '+1'],
        'AU' => ['Australia +61', '+61'],
        'VI' => ['U.S. Virgin Islands +1-340', '+1340'],
    ],

    'second_quote_options' => ['Yes', 'No'],

    'seasons' => ['Spring', 'Summer', 'Autumn', 'Winter'],

];

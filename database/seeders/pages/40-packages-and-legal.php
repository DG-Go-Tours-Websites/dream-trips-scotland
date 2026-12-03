<?php

/*
 * The package list, the wording shared by all package pages, and the legal pages.
 * Legal text was copied from the previous site. It is a starting template that needs legal review.
 * {company}, {phone}, {email} and {address} are filled from the site settings.
 */
return function (Closure $image): array {
    $legal = fn (string $file) => file_get_contents(database_path("seeders/data/content/{$file}.html"));

    return [
        'packages' => [
            'title' => 'Tour Packages',
            'seo_title' => 'Scotland Tour Packages | Dream Trips Scotland',
            'meta_description' => 'Browse self-drive, chauffeur driven and coach tour packages in Scotland, Ireland and Britain. Filter by tour type and destination.',
            'sections' => [
                'intro' => [
                    'eyebrow' => 'Signature Journeys',
                    'heading' => 'Tour Packages For Every Traveller',
                    'text' => 'Every journey is fully customizable. These are our most loved itineraries, perfected over years of delighting travellers.',
                ],
            ],
        ],

        'package-template' => [
            'title' => 'Package page wording',
            'sections' => [
                'rating' => ['score' => '4.8', 'source' => 'Google', 'label' => 'Customer Reviews'],
                'offer' => [
                    'heading' => 'Package Includes',
                    'badge' => 'Special Offer',
                    'expect_heading' => 'What to expect',
                    'expect' => [
                        ['icon' => 'flag', 'text' => 'Local Scottish Guides'],
                        ['icon' => 'star', 'text' => '5 Star Rated on Google'],
                        ['icon' => 'bus', 'text' => 'Guaranteed Departures'],
                        ['icon' => 'bookmark', 'text' => 'Expertly Designed Itineraries'],
                    ],
                    'button' => 'Check Availability',
                ],
                'details' => ['itinerary' => 'Detailed Itinerary', 'highlights' => 'Tour Highlights', 'overnights' => 'Overnights', 'map' => 'Map', 'faqs' => 'Questions'],
                'enquire' => ['heading' => 'Enquire Now!', 'text' => 'Check availability and start your booking...', 'ask' => 'Ask Us A Question'],
                'related' => ['heading' => 'You Might Also Like', 'text' => ''],
                'reviews' => ['shared' => 'shared.customer_reviews'],
            ],
        ],

        'terms-and-conditions' => [
            'title' => 'Terms and Conditions',
            'seo_title' => 'Terms and Conditions | Dream Trips Scotland',
            'meta_description' => 'The terms and conditions for booking and travelling with Dream Trips Scotland.',
            'sections' => [
                'hero' => [
                    'badge' => 'Before You Book',
                    'badge_icon' => 'check',
                    'heading' => 'Terms and',
                    'highlight' => 'Conditions',
                    'text' => 'Please read these terms before you book a Scotland vacation with Dream Trips Scotland.',
                    'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                    'panel' => 'quiz',
                ],
            ],
            'body' => $legal('terms-and-conditions'),
        ],

        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'seo_title' => 'Privacy Policy | Dream Trips Scotland',
            'meta_description' => 'How Dream Trips Scotland collects, uses and protects your personal information.',
            'sections' => [
                'hero' => [
                    'badge' => 'Your Privacy',
                    'badge_icon' => 'lock',
                    'heading' => 'Privacy',
                    'highlight' => 'Policy',
                    'text' => 'How Dream Trips Scotland collects, uses and protects your personal information.',
                    'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                    'panel' => 'quiz',
                ],
            ],
            'body' => $legal('privacy-policy'),
        ],
    ];
};

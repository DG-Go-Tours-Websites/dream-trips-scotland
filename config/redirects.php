<?php

/*
 * Addresses from the previous website that no longer have a page, each sent permanently (301)
 * to the closest one. Old paths are written without slashes. Taken from the old site's sitemap.
 */
$groups = [
    '/self-drive' => [
        'self-drive-haunted-ireland', 'self-drive-historical-ireland', 'self-drive-honeymoon', 'self-drive-live-in-luxury',
        'self-drive-relaxed-pace-tour', 'self-drive-short-break-away', 'self-drive-southern-loop', 'self-drive-the-full-circle',
        'self-drive-wild-atlantic-way',
    ],
    '/private-escorted' => [
        'chauffeur-driven-haunted-ireland', 'chauffeur-driven-historical-ireland', 'chauffeur-driven-honeymoon',
        'chauffeur-driven-live-in-luxury', 'chauffeur-driven-relaxed-pace-tour', 'chauffeur-driven-short-break-away',
        'chauffeur-driven-southern-loop', 'chauffeur-driven-the-full-circle', 'chauffeur-driven-wild-atlantic-way',
        'escorted-tours', 'private-tours', 'luxury-tours',
    ],
    '/coach-tours' => [
        'coach-irish-classic-tour', 'coach-irish-explorer-tour', 'coach-irish-legends-tour', 'coach-irish-spirit-tour',
        'coach-northern-welcome-tour', 'coach-southern-gem', 'coach-taste-of-ireland', 'coach-wild-atlantic-way', 'new-coach-tours',
    ],
    '/scotland-tour' => [
        'explore-scotland', 'exploring-scotland', 'exploring-the-highlands-tour', 'outer-hebrides-scotlands-gaelic-west',
        'scottish-adventure-tour', 'scottish-castles-and-culture-tour', 'scottish-clans-castles-2', 'scottish-dream-8-days',
        'scottish-isles-glens-12-13-days', 'scottish-supreme-8-days', 'taste-scotland-5-6-days', 'the-best-of-scotland-tour',
        'the-scottish-whiskey-historical-tour',
    ],
    '/scotland-and-ireland' => [
        'irish-and-scottish-sample', 'irish-scottish-sampler-8-9-days', 'scots-irish-tour', 'scots-irish-tour-11-days',
        'scottish-irish-dream', 'scottish-irish-dream-13-14-days', 'scottish-irish-gold', 'scottish-irish-gold-14-16-days',
        'taste-scotland-ireland', 'taste-scotland-ireland-10-11-days',
    ],
    '/small-group' => ['small-group-tours'],
    '/large-group' => ['group', 'group-tours', 'group-trips', 'group-payment'],
    '/about-us' => ['reason-choose-us', 'choose-goirish-tours'],
    '/contact-us' => ['contact'],
    '/testimonial' => ['testimonials-new', 'guest-reviews-ratings'],
    '/travel-agents' => ['travel-agents-new', 'directory'],
    '/terms-and-conditions' => ['terms-conditions-new'],
    '/travel-guides' => ['blogs', 'things-to-do', 'top-attractions'],
    // The three articles kept the old site's Ireland addresses until 3 December 2026.
    '/top-10-must-see-destinations-in-scotland' => ['breathtaking-road-trip-routes-to-explore-across-ireland'],
    '/guide-to-scottish-cuisine' => ['discover-irelands-hidden-gems-you-cant-miss'],
    '/best-castles-in-scotland' => ['the-10-best-ways-to-explore-ireland-like-a-local'],
    '/thank-you' => [
        'thank-you-adventure-outdoor-activities', 'thank-you-castles-historic-sites', 'thank-you-chauffeur-driven',
        'thank-you-checklist', 'thank-you-coach-tours', 'thank-you-culinary-delights', 'thank-you-cultural-city-experiences',
        'thank-you-for-magazine-copy', 'thank-you-hidden-gems-local-traditions', 'thank-you-natural-wonders-landscapes',
        'thank-you-self-drive', 'thank-you-things-to-do',
    ],
    '/packages' => [
        '11-day-driftwood-discover-ireland-tour', 'ancient-ireland-6-days', 'bachelors-party-in-ireland', 'best-britain-9-10-days',
        'best-of-ireland-south', 'british-irish-grandeur-14-15-days-tour', 'castles-and-gardens', 'culture-arts-music',
        'elegant-ireland', 'english-knights-wizards-8-days-tour', 'essence-britain-ireland-10-11-days',
        'family-trip-to-ireland-5-fun-days-1', 'food-drink', 'grand-tour-britain-ireland', 'great-british-cities-9-days-tour',
        'haunted-hotspots', 'hidden-gems-curios', 'historical-places-in-ireland-3', 'history-folklore', 'honeymoon',
        'ireland-and-britain', 'ireland-stag-party-planner', 'irish-adventure', 'irish-bachelor-parties', 'irish-classic-2018',
        'irish-gold', 'irish-heritage-dromoland-castle', 'irish-odyssey', 'irish-supreme', 'jewels-of-ireland', 'mystical-ireland',
        'national-parks-nature', 'nine-best-castle-tours-in-ireland', 'quest-throne-7d', 'quest-throne-9d', 'rockin-britain-8-days-tour',
        'sample-itinerary-landing-page', 'scenery-photo-opportunities', 'scenic-britain-11-days-tour', 'senior', 'simple-itinerary',
        'spiritual-religious-sites', 'taste-britain-irland-14-days-tour', 'taste-wales-9-days-tour',
        'the-best-all-inclusive-ireland-deals-unbeatable-value-zero-hassle', 'the-irish-pub-tour',
        'the-ultimate-ireland-group-trip-limited-spots-available', 'top-10-must-see-landmarks-on-your-ireland-vacation',
        'touring-ireland-six-national-parks-3', 'travel-deals', 'voucher', 'why-should-you-chose-ireland-chapter-1sssss',
        'wild-irish-rover-8-days-tour-package-anti-clockwise', 'wild-irish-rover-8-days-tour-package-clockwise-2', 'winter-is-near-4d',
        'winter-is-near-5d',
    ],
    '/' => ['home', 'test'],
];

$redirects = [];
foreach ($groups as $target => $paths) {
    foreach ($paths as $path) {
        $redirects[$path] = $target;
    }
}

return $redirects;

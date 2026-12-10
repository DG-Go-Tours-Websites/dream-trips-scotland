<?php

/* The five tour pages that share one layout. */
return function (Closure $image): array {
    $hero = fn (string $badge, string $heading, string $highlight, string $text, array $bullets, int $imageId) => [
        'badge' => $badge,
        'badge_icon' => 'car',
        'heading' => $heading,
        'highlight' => $highlight,
        'text' => $text,
        'bullets' => $bullets,
        'image' => $imageId,
        'panel' => 'quiz',
    ];

    $grid = fn (string $eyebrow, string $heading, string $text, string $tourType, ?string $destination = null, bool $note = true) => array_filter([
        'type' => 'package-grid',
        'eyebrow' => $eyebrow,
        'heading' => $heading,
        'text' => $text,
        'tour_type' => $tourType,
        'destination' => $destination,
        'note' => $note ? 'Secure Booking · No Hidden Fees · Flexible Cancellation.' : null,
        'ask' => $note ? 'Ask Us A Question' : null,
    ]);

    $ready = fn (array $paragraphs, int $imageId) => [
        'heading' => 'Ready to Start?',
        'paragraphs' => $paragraphs,
        'button' => 'Get Free Quote',
        'image' => $imageId,
    ];

    $testimonials = fn (string $context) => [
        'heading' => 'What Our Guests Say',
        'rating' => 'Excellent • 456+ Reviews on Google',
        'context' => $context,
    ];

    // Sections after the package list are the same on every tour page.
    $tail = fn (string $ctaHeading, string $context, array $readyContent) => [
        'custom_cta' => ['shared' => 'shared.custom_cta', 'heading' => $ctaHeading],
        'payments' => ['shared' => 'home.payments'],
        'testimonials' => $testimonials($context),
        'steps' => ['shared' => 'shared.steps'],
        'ready' => $readyContent,
    ];

    $readyImage = $image('2026/06/ready-to-start_', '', 1920, 600);

    $coachText = 'Experience the very best of Scotland on expertly guided coach tours that combine iconic landmarks, breathtaking landscapes, and authentic local experiences — all enjoyed in complete comfort and without the stress of planning.';
    $irelandText = 'Experience the highlights of Scotland and Ireland with carefully crafted coach tours that combine breathtaking scenery, iconic attractions, and expert local guidance. Enjoy comfortable travel, seamless planning, and unforgettable memories as you explore two extraordinary countries with ease.';

    return [
        'self-drive' => [
            'title' => 'Self Drive',
            'seo_title' => 'Self-Drive Scotland Tours | Explore at Your Own Pace',
            'meta_description' => 'Self-drive Scotland vacations with reserved accommodation, detailed itineraries and travel support. Explore at your own pace and request a free quote.',
            'sections' => [
                'hero' => $hero('Explore Scotland at Your Own Pace', 'The Ultimate', 'Scotland Self-Drive Experience',
                    'Every bend in the road reveals a new side of Scotland — jagged peaks, mirror-still lochs, and stretches of open road that feel entirely your own. We handle every detail of your journey, so you can simply drive, breathe, and take it all in.',
                    ['Curated insights from locals who know Scotland\'s hidden gems', 'Fully planned routes with no logistics to worry about', 'Complete freedom to explore at your own pace'],
                    $image('2026/06/hero-image-2-1', 'Open road through the Scottish Highlands', 1920, 1000)),
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights', 'items' => [
                    ['icon' => 'shield', 'title' => 'Safety First', 'text' => 'Your safety is our top priority. We ensure that all our tours adhere to the highest safety standards.'],
                    ['icon' => 'flag', 'title' => 'Dedicated Travel Support', 'text' => 'Enjoy peace of mind with expert assistance before and during your self-drive adventure.'],
                    ['icon' => 'users', 'title' => 'Best Deals', 'text' => 'Our packages are pocket friendly and fun filled. We ensure that you enjoy every moment.'],
                ]],
                'split' => [
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Discover Scotland by Road',
                    'heading' => 'Self-Drive Vacations with Round-The-Clock Back Up',
                    'quote' => '“At Dream Trips Scotland, we make sure it stays with you forever.”',
                    'paragraphs' => ['Explore Scotland at your own pace with a DreamTripsScotland self-drive tour, discovering breathtaking landscapes, historic landmarks, and authentic local experiences along the way.'],
                    'bullets' => ['Stop when a view stops you. Linger at lunch. Take the long way. You\'re in control.', 'Handpicked accommodations reserved in advance.', 'Detailed itineraries with maps, scenic stops, and local recommendations.'],
                    'button' => 'Start Planning Your Self-Drive Tour',
                    'image' => $image('2026/05/small-group', 'Walkers looking over a Highland valley', 1000, 830),
                    'image_side' => 'left',
                ],
                'packages_self_drive' => $grid('Your Scottish Driving Adventure', 'Explore Our Self-Drive Packages',
                    'Handcrafted itineraries through Scotland’s most extraordinary landscapes, castles, and hidden corners—offering an intimate, unhurried journey designed for those who expect the very best.',
                    'self-drive'),
            ] + $tail('Ready to Plan Your Perfect Self-Drive Tour?', 'self-drive', $ready([
                'Discover Scotland your way with Dream Trips Scotland. Our expert team creates tailored self-drive tours that showcase Scotland’s breathtaking scenery, rich history, and culture.',
                'Get in touch today to start planning your perfect Scottish adventure.',
            ], $readyImage)),
        ],

        'private-escorted' => [
            'title' => 'Chauffeur Driven',
            'seo_title' => 'Escorted Tours in Scotland | Book Now!',
            'meta_description' => 'Private chauffeur-driven tours of Scotland with a driver-guide and an itinerary tailored to your interests, schedule and budget. Request a free quote.',
            'sections' => [
                'hero' => $hero('Relax and Discover Scotland', 'Exclusive', 'Chauffeur-Driven Tour Experience',
                    'Leave the maps and schedules behind. Relax in a premium vehicle while a seasoned chauffeur guides you to Scotland’s most breathtaking corners — at your own pace, on your own terms.',
                    ['Expert chauffeurs with insider local knowledge', 'Stress-free travel with every detail handled for you', 'Memorable moments made for travelers who value comfort'],
                    $image('2026/06/hero-image-6', 'Chauffeur driven car in the Scottish Highlands', 1920, 1000)),
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights'],
                'split' => [
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Expertly Guided Scotland',
                    'heading' => 'Enjoy Chauffeur Tours with Round-the-Clock Support',
                    'quote' => '“Our chauffeur-driven tours take you through Scotland’s most iconic historic sites, including castles, ancient cathedrals, and sacred landmarks”',
                    'paragraphs' => ['Enjoy Scotland in comfort and style with a private escorted tour, complete with your own chauffeur and a personalized itinerary. Every journey is tailored to your interests, schedule, and budget for a truly unforgettable experience.'],
                    'bullets' => ['Travel in comfort with modern vehicles.', 'Enjoy local insight from experienced drivers.', 'Explore Scotland at your own pace.'],
                    'button' => 'Start Planning Your Chauffeur Tour',
                    'image' => $image('2026/06/enjoy-chauffeur-tours-with-round-the-clock-support', 'A chauffeur welcoming travellers', 1000, 830),
                    'image_side' => 'left',
                ],
                'packages_chauffeur' => $grid('Chauffeur-Driven Scotland', 'Choose Your Chauffeured Scottish Adventure',
                    'Experience Scotland through bespoke chauffeur-led itineraries, exploring stunning landscapes, majestic castles, and hidden corners with the privacy, comfort, and attention to detail you expect.',
                    'private-escorted'),
            ] + $tail('Need a Chauffeur Tour Tailored to You?', 'chauffeur', $ready([
                'Ready to plan your dream Scotland vacation? Get in touch with Dream Trips Scotland today. Our travel experts will help create a tailor-made itinerary and guide you every step of the way.',
                'Contact us to ask a question, request a quote, or schedule a call—we’re here to help make your perfect Scottish getaway a reality.',
            ], $readyImage)),
        ],

        'coach-tours' => [
            'title' => 'Coach Tours',
            'seo_title' => 'Trips to Scotland | Coach tour | Vacations | Places to visit',
            'meta_description' => 'Guided coach tours of Scotland, and of Scotland and Ireland, with planned routes and driver-guides. Compare packages and request a free quote.',
            'sections' => [
                'hero' => $hero('Embark on a Scenic Scotland Adventure', 'The Ultimate', 'Coach Tour Awaits',
                    'Sit back and watch Scotland unfold through panoramic windows — heather-clad glens, shimmering lochs, and dramatic coastlines around every bend. We take care of the driving and the planning, so all that’s left for you to do is relax and soak in the views.',
                    ['Friendly driver-guides who share Scotland\'s stories and hidden gems', 'Comfortable, carefully planned routes with no stress or logistics', 'Memorable journeys shared with a like-minded group of travelers'],
                    $image('2026/06/hero-image-1-1', 'Tour coach on a Scottish road', 1920, 1000)),
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights'],
                'split' => [
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Scenic Coach Tours of Scotland',
                    'heading' => 'Explore Scotland with Premium Coach Tours',
                    'quote' => '“Whether you’re travelling with friends, family, or colleagues, our expertly guided coach tours ensure comfort, convenience, and a truly immersive Scottish adventure.”',
                    'paragraphs' => ['Discover the best of Scotland with our Premium Coach Tours, exploring Edinburgh, the Highlands, and beyond while experiencing the country’s rich history, culture, and breathtaking scenery.'],
                    'bullets' => ['Share unforgettable experiences with fellow travelers.', 'Enjoy handpicked 4-star accommodations and curated experiences.', 'Explore with expert guides who bring Scotland’s history and culture to life.'],
                    'button' => 'Start Planning Your Coach Tour',
                    'image' => $image('2026/06/coach-tour', 'Travellers enjoying a coach tour of Scotland', 1000, 830),
                    'image_side' => 'left',
                ],
                'packages_ireland' => $grid('Guided Scotland & Ireland Coach Tours', 'Scotland and Ireland Coach Tours', $irelandText, 'coach-tours', 'scotland-and-ireland', false)
                    + ['packages' => ['the-emerald-highland-experience', 'southern-loop-ireland', 'classic-scotland-loop', 'full-loop-ireland']],
                'packages_scotland' => $grid('Guided Scotland Coach Tours', 'Scotland Coach Tours', $coachText, 'coach-tours', 'scotland') + ['hidden' => true],
            ] + $tail('Find Your Perfect Coach Tour', 'coach', $ready([
                'Ready for the Scottish getaway you deserve? Get in touch with Dream Trips Scotland today. Our travel experts will help you create the perfect itinerary and provide support every step of the way.',
                'Contact us to ask a question, request more information, or schedule a call. We’re here to help you find the ideal Scotland experience.',
            ], $readyImage)),
        ],

        'scotland-tour' => [
            'title' => 'Scotland Tours',
            'seo_title' => 'Scotland Coach Tours | Dream Trips Scotland',
            'meta_description' => 'Expertly planned coach tours of Scotland taking in iconic landmarks, landscapes and local experiences. Request a free quote.',
            'sections' => [
                'hero' => $hero('Explore 100s of Deals Today', 'Discover Your Perfect', 'Scotland Coach Tour Vacation',
                    'Experience the best of Scotland’s breathtaking landscapes and hidden gems from the comfort of our luxury coaches—all expertly planned for a seamless journey.',
                    ['Local experts showcasing Scotland\'s iconic sights and hidden gems', 'Seamlessly organized tours with every detail covered', 'Travel and share the journey with like-minded adventurers'],
                    $image('2026/05/scotland-tours-2', 'Scottish castle beside a loch', 1920, 1000)),
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights'],
                'packages_scotland' => $grid('Guided Scotland Coach Tours', 'Scotland Coach Tours', $coachText, 'coach-tours', 'scotland'),
            ] + $tail('Find Your Perfect Coach Tour', 'coach', $ready(
                ['Experience Scotland’s spectacular landscapes, fascinating heritage, and vibrant culture on expertly planned tours.'],
                $readyImage)),
        ],

        'scotland-and-ireland' => [
            'title' => 'Scotland and Ireland Tours',
            'seo_title' => 'Scotland and Ireland Coach Tours | Dream Trips Scotland',
            'meta_description' => 'Coach tours combining Scotland and Ireland, with transport, accommodation and planning handled for you. Request a free quote.',
            'sections' => [
                'hero' => $hero('Explore 100s of Deals Today', 'Discover the Best Vacation to', 'Scotland & Ireland',
                    'Discover the very best of Scotland and Ireland as you travel through spectacular scenery, historic landmarks, and hidden gems. Our carefully planned tours handle all the logistics, leaving you free to enjoy every moment along the way.',
                    ['Friendly local experts showcasing the best of Scotland and Ireland', 'Carefully organized tours with transportation, accommodation, and planning handled for you', 'Unique experiences enjoyed alongside like-minded adventurers'],
                    $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900)),
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights'],
                'packages_ireland' => $grid('Guided Scotland & Ireland Coach Tours', 'Scotland and Ireland Coach Tours', $irelandText, 'coach-tours', 'scotland-and-ireland'),
            ] + $tail('Find Your Perfect Coach Tour', 'coach', $ready(
                ['Discover Scotland and Ireland your way with expertly crafted tours showcasing stunning landscapes, rich history, and authentic local experiences.'],
                $image('2026/05/escorted-tours-1', '', 1920, 600))),
        ],
    ];
};

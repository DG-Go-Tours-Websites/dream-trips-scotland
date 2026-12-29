<?php

/*
 * The Honeymoon landing page (/honeymoon), copied from https://dreamtripsscotland.com/honeymoon/ with the Small Group Tours
 * partials (landing header and footer, "fit" => "sgt"). Wording and figures are the old page's and are listed in
 * docs/reference/CONTENT_TO_CONFIRM.md; photos in IMAGE_CREDITS.md. Prices and countdowns come from the packages.
 */
return function (Closure $image): array {
    $google = 'Excellent • 456+ Reviews on Google';

    return [
        'honeymoon' => [
            'title' => 'Honeymoon',
            'seo_title' => 'Scotland Honeymoon Tours | Dream Trips Scotland',
            'meta_description' => 'Private chauffeur-driven honeymoons across Scotland, fully customised for two. Romantic stays, castles and Highland scenery. Request a free quote.',
            'sections' => [
                // No view: switches the page to the landing header and footer (no menu). Switch it off in the admin to bring them back.
                'landing' => [
                    'tagline' => 'Save up to $1000 on unforgettable Scotland tours.',
                    'button' => 'Start Your Adventure',
                    'mobile_tagline' => 'Save $1000 Off',
                    'sticky_text' => 'Save up to $1,000 on Honeymoon Tours',
                    'logo' => $image('2026/05/logo-2-1-69045eacaeb76', 'Dream Trips Scotland', 201, 87),
                ],
                'hero' => [
                    'badge' => 'Trusted by 6,200+ Travelers Since 2010',
                    'badge_icon' => 'flag',
                    'heading' => 'Find Your Perfect Scotland',
                    'highlight' => 'Honeymoon',
                    'text' => 'Celebrate your love with a tailor-made Scotland honeymoon featuring romantic stays, breathtaking scenery, and unforgettable experiences designed just for the two of you.',
                    'stats' => [
                        ['value' => '580+', 'label' => 'Honeymoon Journeys'],
                        ['value' => '4.9', 'label' => 'Guest Rating'],
                        ['value' => '7', 'label' => 'days support'],
                    ],
                    'image' => $image('2026/06/honeymoon-hero', 'A couple embracing on a Highland ridge at sunset above a loch', 1920, 1047),
                    'fit' => 'sgt',
                    'panel' => 'quiz',
                    'quiz_heading' => 'Begin Your Scotland Journey Today',
                ],
                'stats' => [
                    'type' => 'figures',
                    'hide_on_mobile' => true,
                    'items' => [
                        ['icon' => 'car', 'value' => '6,200+', 'label' => 'Guests Explored Scotland'],
                        ['icon' => 'flag-outline', 'value' => '15+', 'label' => 'Years of Scotland Expertise'],
                        ['icon' => 'users', 'value' => '12', 'label' => 'Passionate Scotland Specialists'],
                        ['icon' => 'map-pin', 'value' => '214', 'label' => 'Handpicked Scotland Locations'],
                    ],
                ],
                'about' => [
                    'type' => 'split',
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Romantic Honeymoon Tours',
                    'heading' => 'Your Scottish Honeymoon, Perfectly Curated for Two',
                    'quote' => '"At Dream Trips Scotland, we make sure it stays romantic."',
                    'paragraphs' => ['We craft private chauffeur-driven honeymoons across Scotland with fully customizable itineraries—just you, your partner, and a local expert discovering hidden gems at your own pace.'],
                    'bullets' => [
                        'Private chauffeur-driven tours – Just you and your partner.',
                        'Handpicked romantic locations – Tailored to your interests.',
                        'Local insider knowledge – Authentic Scottish stories & hidden gems.',
                    ],
                    'button' => 'Get Instant Quote',
                    'image' => $image('2026/06/honeymoon-about', 'A couple walking a cliff path towards Neist Point Lighthouse on the Isle of Skye', 1270, 1270),
                    'image_side' => 'left',
                    'tone' => 'white',
                    'fit' => 'sgt',
                    'min_h' => 726,
                    'wide' => true,
                ],
                'packages' => [
                    'type' => 'package-grid',
                    'eyebrow' => 'Love Journeys',
                    'heading' => 'Top Rated Honeymoon Tours',
                    'text' => 'Every honeymoon is unique. We’ve created six private chauffeur tours—each tailored to different interests. Whether you want romantic castles, Highland adventures, or coastal charm, we’ll design the perfect itinerary for you both.',
                    'packages' => [
                        'chauffeured-highlands-isle-of-skye-adventure',
                        'chauffeured-scotlands-iconic-landscapes',
                        'chauffeured-outlander-scotland-adventure',
                        'chauffeured-scotlands-essence',
                        'chauffeured-the-best-of-scotland-exploration',
                        'chauffeured-scotlands-majestic-islands-highlands',
                    ],
                    'fit' => 'sgt',
                    'note' => 'Secure Booking · No Hidden Fees · Flexible Cancellation.',
                    'ask' => 'Ask Us A Question',
                ],
                'custom_cta' => [
                    'shared' => 'shared.custom_cta',
                    'fit' => 'sgt',
                    'eyebrow' => 'Just for Two',
                    'min_h' => 529,
                    'heading' => 'Looking for a Honeymoon Itinerary Made Just for You?',
                    'text' => 'Share your vision, and we’ll create the perfect Scottish experience—just for you two.',
                    'trust' => [
                        ['icon' => 'users', 'text' => 'Scotland Travel Experts'],
                        ['icon' => 'check-circle', 'text' => 'Fully Customized Tours'],
                        ['icon' => 'headset', 'text' => '7 Days Support'],
                        ['icon' => 'thumbs-up', 'text' => 'Stress-Free Planning'],
                    ],
                    'button' => 'Request a Custom Tour',
                ],
                'payments' => [
                    'shared' => 'home.payments',
                    'fit' => 'sgt',
                    'eyebrow' => 'Worry-Free Booking',
                    'min_h' => 772,
                    'heading' => 'Simple, Secure Payments. No Worries Ever.',
                    'text' => 'Book your honeymoon with complete peace of mind. We handle all the details so you can focus on the romance.',
                    'items' => [
                        ['icon' => 'phone-device', 'title' => 'No Stress Booking', 'text' => 'Secure online booking with instant confirmation—no back and forth.'],
                        ['icon' => 'shield', 'title' => 'Secure & Convenient', 'text' => 'Fast, safe, hassle-free transactions for complete booking confidence.'],
                        ['icon' => 'bookmark', 'title' => 'Flexible Payment Options', 'text' => 'Multiple secure payment methods available to suit your preferences.'],
                        ['icon' => 'cash', 'title' => 'Protected Honeymoon', 'text' => 'Your booking is fully protected, so you can travel worry-free.'],
                    ],
                    'button' => 'Book Your Honeymoon Today',
                ],
                'why' => [
                    'shared' => 'home.why',
                    'fit' => 'sgt',
                    'eyebrow' => 'Trusted by Couples',
                    'hide_text_on_mobile' => true,
                    'min_h' => 1050,
                    'heading' => 'Why Couples Choose Dream Trips Scotland',
                    'text' => 'Our reputation is built on one thing — the unforgettable honeymoon experiences our couples come home raving about.',
                    'button' => 'Start Your Honeymoon Journey',
                    'image' => $image('2026/06/honeymoon-why', 'A couple holding hands as they walk across the causeway to Eilean Donan Castle at sunset', 1300, 1300),
                    'items' => [
                        ['icon' => 'heart', 'title' => 'Just You Two', 'text' => 'Intimate, private chauffeur-driven experiences designed exclusively for honeymooners and couples.'],
                        ['icon' => 'hourglass', 'title' => 'Perfectly Paced Days', 'text' => 'Enough time to explore, savor every moment, and never feel rushed from place to place.'],
                        ['icon' => 'service-bell', 'title' => 'Fully Managed', 'text' => 'We handle all logistics—accommodation, dining, routes. You enjoy the romance.'],
                        ['icon' => 'users', 'title' => 'Flexibility & Romance', 'text' => 'Room for spontaneous stops, sunset moments, and personal touches tailored to your story.'],
                    ],
                ],
                'benefits' => [
                    'type' => 'benefits',
                    'eyebrow' => 'Travel Made Simple',
                    'tight' => true,
                    'heading' => 'How We Make Travel Effortless',
                    'text' => 'Explore Scotland stress-free. We take care of every detail, including transport, stays, and experiences, so you enjoy every moment.',
                    'us' => [
                        'badge' => '456+ Five-Star Travelers',
                        'title' => 'DreamTrips Scotland',
                        'items' => [
                            ['title' => 'Expertly Planned Routes', 'text' => 'Thoughtfully designed by local Scotland experts.'],
                            ['title' => 'Exclusive Access', 'text' => 'Enjoy special experiences and priority entry at top attractions.'],
                            ['title' => 'Private Honeymoon Escape', 'text' => 'A private escape for romance, comfort, and unforgettable moments.'],
                            ['title' => 'Intimate Scottish Experiences', 'text' => 'Romantic, personalized experiences for you and your partner.'],
                        ],
                        'button' => 'Start Your Journey Today',
                        'image' => $image('2026/05/scotland-tours-25', 'A couple dining by candlelight in a whisky cellar', 1300, 731),
                    ],
                    'diy' => [
                        'badge' => 'The DIY Travel Problem',
                        'title' => 'Doing It Yourself',
                        'items' => [
                            ['title' => 'Complex Trip Planning', 'text' => 'Time-consuming research on routes, hotels, and logistics.'],
                            ['title' => 'Hidden Costs', 'text' => 'Unexpected fees with no dedicated support.'],
                            ['title' => 'Driving & Navigation Stress', 'text' => 'Unfamiliar roads and daily logistics can be overwhelming.'],
                            ['title' => 'Limited Access & Flexibility', 'text' => 'Less guidance means fewer hidden experiences in Scotland.'],
                        ],
                        'button' => 'Let Us Handle Everything',
                        'image' => $image('2026/05/scotland-2-1', '', 1300, 731),
                    ],
                ],
                'faq' => [
                    'type' => 'faq-image',
                    'eyebrow' => 'Travel FAQs',
                    'min_h' => 1005,
                    'heading' => 'Frequently Asked Questions',
                    'text' => 'Everything you need to know about planning your perfect Scottish honeymoon with us.',
                    'image' => $image('2026/06/honeymoon-faq', 'A couple hiking a Highland path below the Old Man of Storr', 1200, 2149),
                    'items' => [
                        ['q' => 'What makes Dream Trips Scotland different for honeymoons?', 'a' => 'We specialize in private, romantic experiences with a dedicated chauffeur and fully customized itineraries—just for you two. 450+ five-star reviews prove it works.'],
                        ['q' => 'Can I customize my honeymoon itinerary?', 'a' => 'Yes. We design every tour based on your interests, pace, and budget. Completely personalized.'],
                        ['q' => "What's included in the honeymoon tour packages?", 'a' => 'Private chauffeur transport, handpicked accommodations, curated dining, attraction entry, and a personalized itinerary. We handle everything.'],
                        ['q' => 'How far in advance should I book my honeymoon?', 'a' => '2-3 months is ideal, but we work with shorter timelines. Just contact us to check availability.'],
                        ['q' => 'Is Scotland safe for tourists?', 'a' => 'Absolutely. Scotland is one of the safest destinations worldwide. Your chauffeur ensures you’re comfortable and secure.'],
                    ],
                ],
                'gallery' => [
                    'shared' => 'home.gallery',
                    'fit' => 'sgt',
                    'hide_on_mobile' => false,
                    'eyebrow' => 'Travel Moments',
                    'heading' => 'Discover the Best of Scotland',
                    'text' => 'Scotland has a way of taking your breath away around every corner. These are just a few of the romantic moments our honeymoon couples have experienced — and yours could be next.',
                ],
                'reviews' => [
                    'type' => 'group-reviews',
                    'eyebrow' => 'Honeymoon Stories',
                    'min_h' => 761,
                    'heading' => 'What Our Guests Say',
                    'rating' => $google,
                    'items' => [
                        ['name' => 'Sarah & James M.', 'label' => 'Honeymoon Tour', 'quote' => 'Our honeymoon was absolutely perfect. Every detail was thoughtfully planned, yet felt spontaneous and romantic. Our chauffeur knew Scotland like the back of his hand and made us feel like locals. We’ll never forget it.'],
                        ['name' => 'Emma & David L.', 'label' => 'Honeymoon Tour', 'quote' => 'We were nervous about booking a private tour, but this exceeded all expectations. The intimacy of just us two, combined with expert local knowledge, made it unforgettable. Our chauffeur felt like a friend by the end.'],
                        ['name' => 'Lisa & Mark R.', 'label' => 'Anniversary Celebration', 'quote' => 'Best decision we made for our anniversary. Completely customized to what we wanted, stress-free planning, and every moment felt special. We’re already planning our next trip back.'],
                    ],
                ],
                'closing' => [
                    'image' => $image('2026/06/scotland-3', 'Pale Scottish mountain skyline'),
                    'eyebrow' => 'Romance in Scotland',
                    'one_line_on_phone' => true,
                    'min_h' => 611,
                    'wide' => true,
                    'heading' => 'Your Scottish Love Story Starts Here',
                    'paragraphs' => [
                        'The best honeymoons are about the moments you share together and never want to forget. A misty Scottish morning. A whisky tasting that turns into laughter. A guide whose stories become part of your love story. Our private chauffeur tours are built entirely around those moments—just for you two.',
                        'Ready to make yours?',
                    ],
                    'trust' => ['Secure booking', 'Free quote', '5 star Rated'],
                    'button' => 'Plan My Honeymoon Tour',
                ],
            ],
        ],
    ];
};

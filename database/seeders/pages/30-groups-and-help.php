<?php

/* Group tours, testimonials, travel guides, FAQs, contact, quote and thank-you pages. */
return function (Closure $image): array {
    $hero = ['shared' => 'shared.classic_hero'];
    $stories = ['shared' => 'shared.stories'];
    $assurances = ['shared' => 'shared.assurances'];

    $group = fn (string $name, array $included, string $photo, string $photoAlt) => [
        'title' => "{$name} Group",
        'seo_title' => "Coach Tours for {$name} Groups | Book Now!",
        'meta_description' => 'Plan a '.strtolower($name).' group vacation in Scotland with expert guides, comfortable travel and planned itineraries. Request a free quote.',
        'sections' => [
            'hero' => $hero,
            'highlights' => ['shared' => 'shared.highlights'],
            'stories' => $stories,
            'packages_group' => [
                'type' => 'package-grid',
                'heading' => "{$name} Group Vacation Packages",
                'tour_type' => strtolower($name).'-group',
                'empty' => 'Tell us your group size and travel dates and we will send you a quote.',
                'ask' => 'Get Free Quote',
            ],
            'included' => [
                'heading' => "What’s Included in Our {$name} Group Tours?",
                'items' => array_map(fn ($item) => ['title' => $item[0], 'text' => $item[1]], $included),
                'image' => $image($photo, $photoAlt, 1200, 800),
            ],
            'reviews' => ['shared' => 'shared.customer_reviews'],
            'assurances' => $assurances,
            'stories_again' => ['shared' => 'shared.stories'],
        ],
    ];

    return [
        'small-group' => $group('Small', [
            ['Expert Scottish Guide', 'A professional, passionate guide who shares Scotland’s legends, landscapes, and local secrets.'],
            ['Luxury Coach Travel', 'Relax in a spacious, air-conditioned coach with panoramic windows and reclining seats for ultimate comfort.'],
            ['Elegant Accommodations', 'Stay in carefully chosen boutique hotels, country manors, or stylish guesthouses that reflect true Scottish charm.'],
            ['Gourmet Meals', 'Enjoy daily breakfasts, select lunches, and refined dinners showcasing authentic Scottish flavours — including a welcome and farewell dinner.'],
            ['Signature Experiences', 'From castle visits to whisky tastings and Highland adventures — all entry fees and guided tours are included.'],
            ['Dedicated Support Team', 'Our on-the-ground team and 24/7 customer support ensure every detail is flawlessly handled throughout your journey.'],
        ], '2025/05/small-group', 'Piper in full Highland dress playing the bagpipes against a stone wall'),

        'large-group' => $group('Large', [
            ['Professional Tour Director', 'An experienced guide who manages every detail and delivers engaging commentary throughout Scotland’s iconic sites.'],
            ['Spacious Modern Coaches', 'Travel comfortably in a full-size, air-conditioned coach equipped for group travel with ample seating and storage.'],
            ['Group-Friendly Accommodations', 'Enjoy quality hotels and lodgings that cater to larger groups without compromising on comfort or convenience.'],
            ['Curated Group Dining', 'Savour daily breakfasts and pre-arranged group lunches and dinners at trusted local restaurants and hotel dining rooms.'],
            ['Planned Excursions & Highlights', 'All entrance fees, group activities, and guided visits are pre-scheduled for a seamless travel experience.'],
            ['On-Tour Coordination & Support', 'Our dedicated team ensures smooth transitions, timely departures, and round-the-clock assistance during your journey.'],
        ], '2025/05/large-group', 'Visitors in sun hats on a boat trip, looking up at a rocky cliff beside the water'),

        'testimonial' => [
            'title' => 'Testimonials',
            'seo_title' => 'Testimonials | Dream Trips Scotland',
            'meta_description' => 'Read what travellers say about their Scotland vacations with Dream Trips Scotland.',
            'sections' => [
                'hero' => [
                    'badge' => 'Traveller Reviews',
                    'badge_icon' => 'star',
                    'heading' => 'What Our Travellers',
                    'highlight' => 'Say About Scotland',
                    'text' => 'Read what travellers say about their Scotland vacations with Dream Trips Scotland.',
                    'bullets' => ['Reviews from travellers who toured Scotland with us', 'Self-drive, chauffeur-driven and coach tours', 'Request a free quote for your own trip'],
                    'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                    'panel' => 'quiz',
                ],
                // The two review carousels and the four-item strip after "Ready to Start?" are switched off here (they can be switched on in the admin).
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights'],
                'stories' => ['hidden' => true] + $stories,
                // The same reviews as the home page's "What Our Guests Say".
                'reviews' => ['shared' => 'shared.customer_reviews', 'heading' => 'Our Testimonials', 'context' => 'home', 'per_view' => 2, 'autoplay' => 5000],
                'ready' => ['heading' => 'Ready to Start?', 'paragraphs' => ['Tell us when you would like to travel and what you would love to see. One of our travel specialists will put together a free, no-obligation quote for your Scotland trip.'], 'button' => 'Get Free Quote', 'image' => $image('2026/05/small-group-3', '', 1920, 1080)],
                'assurances' => ['hidden' => true] + $assurances,
                'stories_again' => ['hidden' => true, 'shared' => 'shared.stories'],
            ],
        ],

        'travel-guides' => [
            'title' => 'Travel Guides',
            'seo_title' => 'Travel Guides | Dream Trips Scotland',
            'meta_description' => 'Scotland travel guides: must-see destinations, castles, food and a travel checklist to help you prepare for your trip.',
            'sections' => [
                'hero' => $hero,
                'highlights' => ['shared' => 'shared.highlights', 'items' => [
                    ['icon' => 'shield', 'title' => 'Prioritizing Your Safety', 'text' => 'Your safety is our top priority. Every tour meets the highest safety standards for your peace of mind.'],
                    ['icon' => 'flag', 'title' => 'Expertly Certified Guides', 'text' => 'Our guides are fully trained and certified in first aid and safety protocols for your protection.'],
                    ['icon' => 'users', 'title' => 'Unbeatable Offers', 'text' => 'Our packages are budget-friendly and packed with fun, ensuring you enjoy every moment.'],
                ]],
                'stories' => $stories,
                'guides' => [
                    'heading' => 'Choose A Guide',
                    'items' => [[
                        'title' => 'Travel Checklist / Things to Bring',
                        'text' => 'Be fully prepared for your trip with our ultimate travel checklist. From weather-appropriate clothing to essential travel documents, ensure you pack everything you need for an unforgettable adventure.',
                        'button' => 'Download Now!',
                        'image' => $image('2025/02/travel-checklist-things-to-bring_', '', 600, 400),
                    ]],
                ],
                'reviews' => ['shared' => 'shared.customer_reviews'],
                'articles' => ['heading' => 'Explore Our Travel Guide', 'more' => 'Read More'],
                'assurances' => $assurances,
                'stories_again' => ['shared' => 'shared.stories'],
            ],
        ],

        'faqs' => [
            'title' => 'FAQs',
            'seo_title' => 'Scotland Tour FAQs: Booking, Payment & Travel | Dream Trips Scotland',
            'meta_description' => 'Answers about booking, deposits, payments, cancellations, travel insurance and what is included in our Scotland tours.',
            'sections' => [
                'hero' => [
                    'badge' => 'FAQs',
                    'badge_icon' => 'question',
                    'heading' => 'Your Scotland Tour Questions,',
                    'highlight' => 'Answered',
                    'text' => 'Answers about booking, deposits, payments, cancellations, travel insurance and what is included in our Scotland tours.',
                    'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                    'panel' => 'quiz',
                ],
                'highlights' => ['hide_on_mobile' => true, 'shared' => 'shared.highlights'],
                'stories' => ['hidden' => true] + $stories,
                'faq_list' => ['type' => 'faq-list', 'heading' => 'Frequently Asked Questions', 'text' => 'Helpful answers to your most common Scotland travel questions, all in one place.'],
                'ready' => ['heading' => 'Ready to Start?', 'paragraphs' => ['Tell us when you would like to travel and what you would love to see. One of our travel specialists will put together a free, no-obligation quote for your Scotland trip.'], 'button' => 'Get Free Quote', 'image' => $image('2026/05/small-group-3', '', 1920, 1080)],
                'assurances' => $assurances,
                'stories_again' => ['hidden' => true, 'shared' => 'shared.stories'],
            ],
        ],

        'contact-us' => [
            'title' => 'Contact Us',
            'seo_title' => 'Contact Us | Dream Trips Scotland',
            'meta_description' => 'Call, email or send us a message to plan your Scotland vacation with Dream Trips Scotland.',
            'sections' => [
                'hero' => [
                    'badge' => 'Contact Us',
                    'badge_icon' => 'phone',
                    'heading' => 'Get in Touch With',
                    'highlight' => 'Dream Trips Scotland',
                    'text' => 'Call, email or send us a message to plan your Scotland vacation with Dream Trips Scotland.',
                    'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                    'panel' => 'quiz',
                ],
                'contact' => ['heading' => 'Contact Information', 'phone_note' => 'USA/Canada', 'map_heading' => 'Find Us on Google Maps'],
                'assurances' => $assurances,
                'stories' => $stories,
            ],
        ],

        'get-quote' => [
            'title' => 'Get Quote',
            'seo_title' => 'Get a Quote | Dream Trips Scotland',
            'meta_description' => 'Request a free, no obligation quote for your Scotland vacation from Dream Trips Scotland.',
            'sections' => [
                'quote_form' => [
                    'type' => 'quote-form',
                    'heading' => 'Get an Instant Quote',
                    'text' => 'Compare 100s of Packages to find the Best Value Dream Trips to Scotland.',
                    'form_heading' => 'Fill out the form below',
                ],
            ],
        ],

        'thank-you' => [
            'title' => 'Thank You',
            'seo_title' => 'Thank you | Dream Trips Scotland',
            'meta_description' => 'Thank you for your enquiry. One of our travel experts will be in touch by email.',
            'noindex' => true,
            'sections' => [
                'thank_you' => [
                    'type' => 'thank-you',
                    'heading' => 'Tapadh leat (Thank You)',
                    'image' => $image('2025/06/81329-castle-campbell-large-1-2-1-684305b344622', 'Castle Campbell', 1024, 402),
                    'subheading' => 'Thank You for Choosing Dream Trips Scotland!',
                    'paragraphs' => [
                        'Congratulations on taking the first step towards your unforgettable Scottish adventure! Keep an eye on your inbox—we’ll be in touch shortly. Your inquiry has been assigned to one of our travel experts, who will reach out via email to answer any questions and work closely with you to create the perfect trip to Scotland.',
                        'In the meantime, why not explore some of our exciting packages below? Start envisioning the experiences waiting for you, and get ready to immerse yourself in the beauty and magic of Scotland!',
                    ],
                ],
                'packages_featured' => ['type' => 'package-grid', 'heading' => 'Explore Our Packages', 'featured' => true, 'limit' => 3, 'more' => 'View more packages'],
                'perks' => [
                    'heading' => 'Booking with Us is as Easy as It Gets Plus, Exclusive Perks!',
                    'items' => [
                        ['icon' => 'flag', 'title' => 'Official Scotland Tour Operator', 'text' => 'Authentic, expert-led experiences with seamless service.'],
                        ['icon' => 'users', 'title' => '50% Off for Group Organizers', 'text' => 'Get rewarded when booking for 6 or more people'],
                        ['icon' => 'calendar', 'title' => 'Seamless Booking Process', 'text' => 'Choose your package, select your dates, and book in just a few clicks'],
                        ['icon' => 'check-circle', 'title' => 'Instant Confirmation', 'text' => 'No waiting—lock in your trip and start planning the adventure!'],
                    ],
                ],
            ],
        ],
    ];
};

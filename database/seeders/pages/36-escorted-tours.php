<?php

/*
 * The Escorted Tours landing page (/escorted-tours), copied from https://dreamtripsscotland.com/escorted-tours/ at the
 * owner's request (28 to 30 December 2026). It is built from the same sections as Small Group Tours. Figures and
 * wording are the old page's and are listed in docs/reference/CONTENT_TO_CONFIRM.md; photos in IMAGE_CREDITS.md.
 * Prices and countdowns come from the packages.
 */
return function (Closure $image): array {
    $google = 'Excellent • 456+ Reviews on Google';

    return [
        'escorted-tours' => [
            'title' => 'Escorted Tours',
            'seo_title' => 'Escorted Tours Scotland | Dream Trips Scotland',
            'meta_description' => 'Escorted tours of Scotland with a private driver and an expert guide. No driving stress, no navigation worries, no logistics hassle. Request a free quote.',
            'sections' => [
                // No view: switches the page to the landing header and footer (no menu). Switch it off in the admin to bring them back.
                'landing' => [
                    'tagline' => 'Save up to $1000 on unforgettable Scotland tours.',
                    'button' => 'Start Your Adventure',
                    'mobile_tagline' => 'Save $1000 Off',
                    'sticky_text' => 'Save up to $1,000 on Escorted Tours',
                    'logo' => $image('2026/05/logo-2-1-69045eacaeb76', 'Dream Trips Scotland', 201, 87),
                ],
                'hero' => [
                    'badge' => 'Scotland\'s Top-Rated Escorted Tours',
                    'badge_icon' => 'star',
                    'heading' => 'Escorted Tours –',
                    'highlight' => 'Sit Back, Relax, Discover Scotland',
                    'text' => 'No driving stress, no navigation worries, no logistics hassle. Just you, a private driver, an expert guide, and Scotland’s most beautiful landscapes unfolding around you.',
                    'stats' => [
                        ['value' => '650+', 'label' => 'Escorted Journeys'],
                        ['value' => '4.9', 'label' => 'Guest Rating'],
                        ['value' => '7', 'label' => 'Days Support'],
                    ],
                    'image' => $image('2026/06/hero-image-3', 'Misty Highland peaks at dusk', 1920, 1080),
                    'fit' => 'esc',
                    'panel' => 'quiz',
                    'quiz_heading' => 'Begin Your Scotland Journey Today',
                    'quiz_title' => 'lg',
                    'quiz_stats' => [
                        ['icon' => 'map-pin', 'text' => '214 Scotland Locations'],
                        ['icon' => 'car', 'text' => '149 Escorted Tours'],
                        ['icon' => 'users', 'text' => '12 Personal Advisors'],
                    ],
                ],
                'trust' => [
                    'fit' => 'esc',
                    'type' => 'trust-strip',
                    'hide_on_mobile' => true,
                    'label' => 'Why travel with us',
                    'items' => [
                        ['icon' => 'star-outline', 'title' => 'Trusted by Travelers', 'text' => 'Top rated by travelers across Scotland. Based on 456+ reviews.'],
                        ['icon' => 'flag-outline', 'title' => 'Local Expertise', 'text' => 'Beyond the guidebook. Deeply rooted in Scotland.'],
                        ['icon' => 'feature-safety', 'title' => 'Safety First', 'text' => 'Explore Scotland with complete peace of mind.'],
                        ['icon' => 'headset', 'title' => 'Customer Support', 'text' => 'Dedicated personal support from start to finish.'],
                    ],
                ],
                'about' => [
                    'type' => 'split',
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Driven By Experts',
                    'heading' => 'Scotland\'s Most Trusted Escorted Tour Specialists',
                    'quote' => '“See Scotland with someone who knows it best.”',
                    'paragraphs' => ['With 15+ years of expertise, we’ve perfected stress-free Scottish travel. Our local guides and private drivers handle everything—so you can simply relax and enjoy Scotland’s beauty and stories.'],
                    'bullets' => [
                        'Private driver & expert guide included',
                        'Stress-free and fully inclusive',
                        'Authentic local experiences',
                        'Exclusive local knowledge and insights',
                    ],
                    'button' => 'Get Instant Quote',
                    'image' => $image('2026/06/scotlands-most-trusted-escorted-tour-specialists', 'A family stepping out of a chauffeur car on an Edinburgh street', 1270, 708),
                    'image_side' => 'left',
                    'tone' => 'white',
                    'fit' => 'esc',
                    'badge' => ['value' => 15, 'label' => 'Years of Scotland Expertise'],
                ],
                'journeys' => [
                    'fit' => 'esc',
                    'type' => 'guided-journeys',
                    'eyebrow' => 'Signature Tours',
                    'heading' => 'Our Most Popular Escorted Tours',
                    'text' => 'Choose the escorted experience that fits your travel style. From senior-friendly pacing to family adventures to completely customized journeys — we handle the driving and planning while you enjoy Scotland.',
                    'image' => $image('2026/05/scotland-bg', '', 1920, 700),
                    'label' => 'Custom Built Itinerary',
                    'button' => 'Get Quote',
                    'button_caps' => true,
                    'items' => [
                        [
                            'title' => 'Senior Escorted Tours', 'reviews' => 115,
                            'text' => 'Comfortable, stress-free Scottish travel designed for relaxed pacing, accessibility, and ease.',
                            'bullets' => ['Private Driver & Expert Guide', 'Relaxed Daily Pace', 'All Logistics Handled'],
                            'image' => $image('2026/06/senior-escorted-tours', 'A guide and a group looking over Eilean Donan Castle beside a private van', 900, 502),
                        ],
                        [
                            'title' => 'Family Escorted Tours', 'reviews' => 213,
                            'text' => 'Create family memories with expert guidance, private transportation, and activities suited to all ages.',
                            'bullets' => ['Expert Local Guides', 'Family-Friendly Activities', 'Flexible Scheduling'],
                            'image' => $image('2026/06/family-escorted-tours', 'A family with a chauffeur car in front of Edinburgh Castle', 900, 502),
                        ],
                        [
                            'title' => 'Custom Private Tours', 'reviews' => 190,
                            'text' => 'Your vision, your pace, your Scotland. Completely tailored escorted journeys designed exactly as you imagine.',
                            'bullets' => ['100% Customizable', 'Personal Travel Concierge', 'Seamless Logistics & Support'],
                            'image' => $image('2026/06/custom-private-tours-escorted', 'A guide and a group walking along a harbour street', 900, 502),
                        ],
                    ],
                ],
                'packages' => [
                    'type' => 'package-grid',
                    'eyebrow' => 'Your Journey, Your Way',
                    'heading' => 'The Perfect Way to Explore Scotland',
                    'text' => 'No driving, no planning stress, no hassle. Just relax with a private driver and expert guide while Scotland unfolds around you.',
                    'packages' => [
                        'chauffeured-highlands-isle-of-skye-adventure',
                        'chauffeured-scotlands-iconic-landscapes',
                        'chauffeured-outlander-scotland-adventure',
                        'chauffeured-scotlands-essence',
                        'chauffeured-the-best-of-scotland-exploration',
                        'chauffeured-scotlands-majestic-islands-highlands',
                    ],
                    'fit' => 'esc',
                    'note' => 'Secure Booking · No Hidden Fees · Flexible Cancellation.',
                    'ask' => 'Ask Us A Question',
                    'perks' => ['Private Driver & Expert Guide', 'Fully Customized Itinerary', '7 Days Customer Support'],
                ],
                'custom_cta' => [
                    'shared' => 'shared.custom_cta',
                    'fit' => 'esc',
                    'eyebrow' => 'Crafted for You',
                    'heading' => 'Want an Escorted Tour Just for You?',
                    'text' => 'Tell us about your travel style, group size, and vision — we’ll design a stress-free Scottish journey with a private driver and expert guide handling everything.',
                    'trust' => [
                        ['icon' => 'users', 'text' => 'Scotland Travel Experts'],
                        ['icon' => 'check-circle', 'text' => 'Fully Customized Tours'],
                        ['icon' => 'headset', 'text' => '7 Day Customer Support'],
                        ['icon' => 'thumbs-up', 'text' => 'Stress-Free Planning'],
                    ],
                    'button' => 'Request a Custom Tour',
                ],
                'payments' => [
                    'shared' => 'home.payments',
                    'fit' => 'esc',
                    'eyebrow' => 'Worry-Free Adventures',
                    'heading' => 'Discover Scotland the Stress-Free Way',
                    'text' => 'We take care of every detail so you can simply show up, breathe in the Highland air, and let Scotland do the rest.',
                    'items' => [
                        ['icon' => 'feature-safety', 'title' => 'Safety & Peace of Mind', 'text' => 'Carefully planned routes with experienced native Scottish guides by your side every step of the way.'],
                        ['icon' => 'users', 'title' => 'No Driving. No Worries.', 'text' => 'Forget left-hand roads and roundabouts. Transport is handled so you can relax and enjoy scenery.'],
                        ['icon' => 'search', 'title' => 'Guided, Yet Unrushed', 'text' => 'A thoughtfully structured journey with flexibility built in — time to linger, explore, and breathe it all in.'],
                        ['icon' => 'hourglass', 'title' => 'Well-Paced Journeys', 'text' => 'Thoughtfully balanced days that focus on enjoyment, not exhaustion.'],
                    ],
                    'button' => 'Get Your Exclusive Deal Now!',
                ],
                'why' => [
                    'shared' => 'home.why',
                    'fit' => 'esc',
                    'eyebrow' => 'Expert-Led Travel',
                    'heading' => 'Why We\'re The Right Choice For Your Escorted Tour',
                    'text' => 'No driving stress. No navigation worries. No logistics hassle. Just a private driver, an expert guide, and a carefully crafted Scottish experience designed entirely around your comfort and interests.',
                    'button' => 'Star Your Journey Now',
                    'image' => $image('2026/06/why-were-the-right-choice-for-your-escorted-tour', 'A guide showing a family the Fairy Pools on Skye', 1300, 725),
                    'items' => [
                        ['icon' => 'why-highlights', 'title' => 'Private Driver & Guide', 'text' => 'Relax while we handle everything — driving, navigation, and sharing Scotland’s authentic stories.'],
                        ['icon' => 'why-flexible', 'title' => 'Flexible & Adaptable', 'text' => 'We adapt in real time—finding hidden gems, adjusting pace, and making every moment count.'],
                        ['icon' => 'why-pricing', 'title' => '100% Transparent Pricing', 'text' => 'One price covers driver, guide, stays, meals, activities, and transfers—no surprises.'],
                        ['icon' => 'why-culture', 'title' => 'Authentic Experiences', 'text' => 'Whisky tastings, ceilidh nights, and castle tours—authentic Scottish moments for you.'],
                    ],
                ],
                'benefits' => [
                    'fit' => 'esc',
                    'type' => 'benefits',
                    'eyebrow' => 'Simplified Travel',
                    'heading' => 'How We Make Travel Effortless',
                    'text' => 'Leave the planning to us. From seamless transportation and handpicked accommodations to expert local guides, every detail is carefully arranged so you can focus on experiencing the very best of Scotland.',
                    'us' => [
                        'badge' => '456+ Five-Star Travelers',
                        'title' => 'With Dreamtrips Scotland',
                        'items' => [
                            ['title' => 'Expertly Planned Routes', 'text' => 'Thoughtfully designed by local Scotland experts.'],
                            ['title' => 'Exclusive Access', 'text' => 'Enjoy special experiences and priority entry at top attractions.'],
                            ['title' => 'Fully Escorted Tours', 'text' => 'Seamless journeys led by dedicated local experts.'],
                            ['title' => 'Private Driver & Guide', 'text' => 'Relax while we handle driving and navigation'],
                        ],
                        'button' => 'Start Your Journey Today',
                        'image' => $image('2026/05/customized-small-group-tours', 'A group enjoying a boat trip on a Scottish loch', 1300, 726),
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
                'gallery' => [
                    'shared' => 'home.gallery',
                    'fit' => 'esc',
                    'hide_on_mobile' => false,
                    'eyebrow' => 'Gallery',
                    'heading' => 'Discover the Best of Scotland',
                    'text' => 'An inside look at the landscapes, culture, and unforgettable experiences that await you on our expertly guided journeys.',
                ],
                'reviews' => [
                    'fit' => 'esc',
                    'type' => 'group-reviews',
                    'eyebrow' => 'Testimonials',
                    'heading' => 'What Our Guests Say',
                    'rating' => $google,
                    'label' => 'Escorted Tour',
                    'image' => $image('2026/06/why-we-are-the-right-choice-for-you', 'A guide leading a group along a Highland path', 1920, 1080),
                    'items' => [
                        ['name' => 'Linda & Robert M.', 'quote' => 'We had absolutely no idea what to expect from our first trip to Scotland but Dream Trips Scotland made every single moment completely effortless. Our guide David knew every hidden corner of the Highlands and made us feel like locals from day one. We will absolutely be back.', 'image' => $image('2026/05/jen-san-fillippo', '', 128, 128)],
                        ['name' => 'Susan & James T.', 'quote' => 'After years of talking about visiting Scotland my husband and I finally did it and we are so glad we chose Dream Trips Scotland. No stress, no confusion, just pure Scotland from the moment we arrived. The Isle of Skye took our breath away completely.', 'image' => $image('2026/05/cindy-rigoli', '', 128, 128)],
                        ['name' => 'Nancy W.', 'quote' => 'As someone who worries about traveling abroad this escorted tour was the perfect solution. Every transfer, every hotel, every meal was handled flawlessly. I never once felt stressed or confused. Scotland was magical and Dream Trips made it feel completely safe and personal.', 'image' => $image('2026/05/brendan-tolley', '', 128, 128)],
                    ],
                ],
                'steps' => [
                    'fit' => 'esc',
                    'shared' => 'shared.steps',
                    'tone' => 'white',
                    'eyebrow' => 'Booking Process',
                ],
                'faq' => [
                    'fit' => 'esc',
                    'type' => 'faq-image',
                    'eyebrow' => 'Find Answers',
                    'heading' => 'Frequently Asked Question',
                    'items' => [
                        ['q' => 'What makes DreamTrips Scotland different from other tour companies?', 'a' => 'We specialize in private escorted tours with a dedicated driver and expert guide. With 15+ years of experience, we handle all logistics — driving, planning, navigation — so you relax and enjoy Scotland authentically.'],
                        ['q' => 'Can I customize my tour itinerary?', 'a' => 'Absolutely. Every escorted tour is completely customized to your interests, pace, and preferences. Tell us what you’d like to experience, and we’ll design it.'],
                        ['q' => "What's included in the tour packages?", 'a' => 'Private driver, expert guide, accommodations, most meals, curated activities, and all transportation are included. We’ll detail everything in your custom quote.'],
                        ['q' => 'How far in advance should I book?', 'a' => 'We recommend 8-12 weeks for best availability, though we’re flexible. Contact us to discuss your preferred dates.'],
                        ['q' => 'Is Scotland safe for tourists?', 'a' => 'Yes, Scotland is very safe. Our experienced guides know all the best routes and destinations, prioritizing your comfort and security throughout your journey.'],
                    ],
                ],
                'closing' => [
                    'fit' => 'esc',
                    'image' => $image('2026/06/scotland-3', 'Pale Scottish mountain skyline'),
                    'heading' => 'Relax, Explore, Remember – Let Us Handle the Rest',
                    'eyebrow' => 'Relaxed Exploration',
                    'paragraphs' => [
                        'Scotland is best experienced without the stress of driving or planning. With a private driver and expert guide, you get to sit back, soak in every moment, and create memories that will last a lifetime. The kind of trip you’ll be talking about for years to come.',
                        'Ready to experience it for yourself?',
                    ],
                    'trust' => ['Secure booking', 'Free quote', '5 Star Rated'],
                    'button' => 'Plan My Scotland Tour',
                ],
            ],
        ],
    ];
};

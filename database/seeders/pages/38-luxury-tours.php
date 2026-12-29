<?php

/*
 * The Luxury Tours landing page (/luxury-tours), copied from https://dreamtripsscotland.com/luxury-tours/ at the owner's
 * request (29 December 2026): the text and links come from the live page, the layout from the owner's full-page screenshot.
 * It is built from the Small Group Tours sections ('fit' => 'sgt' / 'esc') plus the 'lux' options: the gold hero, the dark
 * trust strip, the two-photo About, the three dark payment boxes, the "row" Why, the dark reviews and the two lattice bands.
 * Figures and wording are the old page's and are listed in docs/reference/CONTENT_TO_CONFIRM.md; photos in IMAGE_CREDITS.md.
 * Prices and countdowns come from the packages.
 */
return function (Closure $image): array {
    $google = 'Excellent • 456+ Reviews on Google';

    return [
        'luxury-tours' => [
            'title' => 'Luxury Tours',
            'seo_title' => 'Luxury Tours Scotland | Dream Trips Scotland',
            'meta_description' => 'Luxury private tours of Scotland: château stays, exclusive estate access and Michelin-starred dining, guided by those who know Scotland’s hidden treasures. Request a free quote.',
            'sections' => [
                // No view: switches the page to the landing header and footer (no menu). Switch it off in the admin to bring them back.
                'landing' => [
                    'tagline' => 'Save up to $1000 on unforgettable Scotland tours.',
                    'topbar' => 'dark',
                    'button' => 'Start Your Adventure',
                    'mobile_tagline' => 'Save $1000 Off',
                    'sticky_text' => 'Save up to $1,000 on Luxury Tours',
                    'logo' => $image('2026/05/logo-2-1-69045eacaeb76', 'Dream Trips Scotland', 201, 87),
                ],
                'hero' => [
                    'badge' => 'Trusted by 6,200+ Travelers Since 2010',
                    'badge_icon' => 'flag',
                    'heading' => 'Luxury Private Tours for the',
                    'highlight' => 'Discerning Traveler.',
                    'text' => 'Private château stays, exclusive estate access, and Michelin-starred dining—guided by those who know Scotland’s hidden treasures. Designed for those who expect nothing less than exceptional.',
                    'stats' => [
                        ['value' => '500+', 'label' => 'Private Journeys'],
                        ['value' => '4.9', 'label' => 'Guest Rating'],
                        ['value' => '214', 'label' => 'Premium Destinations'],
                    ],
                    'image' => $image('2026/06/luxury-tours-hero', 'A couple dining on a balcony above Edinburgh Old Town at sunset', 1920, 1071),
                    'fit' => 'sgt',
                    'tone' => 'lux',
                    'panel' => 'quiz',
                    'quiz_heading' => 'Begin Your Scotland Journey Today',
                    'quiz_title' => 'lg',
                    'quiz_stats' => [
                        ['icon' => 'map-pin', 'text' => '214 Scotland Locations'],
                        ['icon' => 'car', 'text' => '149 Luxury Tours'],
                        ['icon' => 'users', 'text' => '12 Personal Advisors'],
                    ],
                ],
                'trust' => [
                    'fit' => 'sgt',
                    'type' => 'trust-strip',
                    'tone' => 'dark',
                    'hide_on_mobile' => true,
                    'label' => 'Why travel with us',
                    'items' => [
                        ['icon' => 'award', 'title' => '15 Years of Excellence', 'text' => 'Crafting Scotland journeys since 2009'],
                        ['icon' => 'shield-lock', 'title' => 'Fully Bonded & Insured', 'text' => 'Travel with complete confidence'],
                        ['icon' => 'timer', 'title' => '100% Tailor-Made', 'text' => 'No two journeys are alike'],
                    ],
                ],
                'about' => [
                    'type' => 'split',
                    'eyebrow' => 'Expert Guided Luxury',
                    'heading' => 'Luxury Scotland Tours, Expertly Guided.',
                    'paragraphs' => [
                        'Our premium chauffeurs and guides are historians, storytellers, and lifelong Scots who open doors others can’t access and share Scotland’s authentic stories.',
                        'Every guide is hand-selected for their deep local knowledge and refined ability to elevate your experience. They know the private estates, the Michelin-starred restaurants, the after-hours museum access. They’re invested in making your journey exceptional.',
                    ],
                    'button' => 'Plan Your Luxury Journey',
                    'image' => $image('2026/06/luxury-about-edinburgh', 'Two men and a woman beside a chauffeur car on an Edinburgh street', 1270, 708),
                    'second' => ['image' => $image('2026/06/luxury-about-glenfinnan', 'Four guests with a camera looking across the Glenfinnan Viaduct at sunset', 900, 502)],
                    'image_side' => 'left',
                    'tone' => 'white',
                    'fit' => 'sgt',
                    'collage' => true,
                    'hide_on_mobile' => true,
                ],
                'journeys' => [
                    'fit' => 'sgt',
                    'type' => 'guided-journeys',
                    'bullet_image' => 'images/icons/group-flag.png',
                    'eyebrow' => 'Top Luxury Picks',
                    'heading' => 'Our Most Popular Luxury Tours',
                    'text' => 'Discover the journeys discerning travelers choose most. Five-star stays, exclusive access, expertly curated.',
                    'image' => $image('2026/05/scotland-bg', '', 1920, 700),
                    'label' => 'Custom Built Itinerary',
                    'button' => 'Get Quote',
                    'button_caps' => true,
                    'items' => [
                        [
                            'title' => 'Luxury Castle & Estate Tours', 'reviews' => 118,
                            'text' => 'Stay in Scotland’s most exclusive castles and private estates. Private tours, après-dinner whisky, and access few ever experience.',
                            'bullets' => ['Private Castle & Estate Stays', 'Exclusive After-Hours Access', 'Premium Chauffeur-Guide'],
                            'image' => $image('2026/06/luxury-castle-estate-tours', 'Guests walking towards a Highland castle at sunset', 900, 502),
                        ],
                        [
                            'title' => 'Luxury Golf Tours', 'reviews' => 213,
                            'text' => 'Play Scotland’s most exclusive courses with a premium chauffeur-guide. Michelin-starred dining and luxury stays between rounds.',
                            'bullets' => ['Access to Championship Courses', 'Luxury Accommodations & Fine Dining', 'Personalized Golf Itineraries'],
                            'image' => $image('2026/06/luxury-golf-tours', 'A group of golfers walking along a links fairway at sunset', 900, 502),
                        ],
                        [
                            'title' => 'Luxury Custom Tours', 'reviews' => 190,
                            'text' => 'Your vision, our expertise. Completely bespoke luxury experiences crafted to your exact preferences and interests.',
                            'bullets' => ['100% Customizable', 'Exclusive VIP Experiences', 'Premium Everything'],
                            'image' => $image('2026/06/luxury-custom-tours', 'Guests wearing headsets on a helicopter flight over the Cuillin mountains', 900, 502),
                        ],
                    ],
                ],
                'packages' => [
                    'type' => 'package-grid',
                    'eyebrow' => 'Curated Luxury Tours',
                    'heading' => 'Top Luxury Tour Packages',
                    'text' => 'Six signature journeys, each crafted to reveal a side of Scotland most visitors never find.',
                    'packages' => [
                        'chauffeured-highlands-isle-of-skye-adventure',
                        'chauffeured-scotlands-iconic-landscapes',
                        'chauffeured-outlander-scotland-adventure',
                        'chauffeured-scotlands-essence',
                        'chauffeured-the-best-of-scotland-exploration',
                        'chauffeured-scotlands-majestic-islands-highlands',
                    ],
                    'fit' => 'sgt',
                    'tone' => 'lux',
                    'perks' => ['Expert Guide & Private Driver', 'Handpicked Hotels & Custom Itinerary', '7 Days Customer Support'],
                ],
                'custom_cta' => [
                    'shared' => 'shared.custom_cta',
                    'fit' => 'sgt',
                    'tone' => 'lux',
                    'eyebrow' => 'Luxury Your Way',
                    'heading' => 'Want a Luxury Tour Tailored to You?',
                    'text' => 'Share your plans, and we’ll create the perfect Scotland itinerary.',
                    'trust' => [
                        ['icon' => 'users', 'text' => 'Scotland Travel Experts'],
                        ['icon' => 'check-circle', 'text' => 'Fully Customized Tours'],
                        ['icon' => 'headset', 'text' => '24/7 Travel Support'],
                        ['icon' => 'thumbs-up', 'text' => 'Stress-Free Planning'],
                    ],
                    'button' => 'Request a Custom Tour',
                ],
                'payments' => [
                    'shared' => 'home.payments',
                    'fit' => 'esc',
                    'tone' => 'lux',
                    'eyebrow' => 'Pure Travel Ease',
                    'heading' => 'Discover Scotland the Stress-Fress Way',
                    'text' => 'We take care of every detail so you can simply show up, breathe in the Highland air, and let Scotland do the rest.',
                    'items' => [
                        ['icon' => 'users', 'title' => 'Every Detail. Already Handled.', 'text' => 'Native Scottish experts plan every moment — the hidden gems, the perfect pace, the insider stops. You arrive knowing nothing has been left to chance.'],
                        ['icon' => 'search', 'title' => 'Insider Access. Zero Queues.', 'text' => 'Private guide relationships open doors public tours never reach. Exclusive access, no crowds, no wasted hours — just the best of Scotland, all yours.'],
                        ['icon' => 'shield', 'title' => 'We Drive. You Discover.', 'text' => 'No left-hand roads, no roundabouts, no stress. Your private Scottish chauffeur handles every transfer so you simply sit back and let Scotland unfold.'],
                    ],
                    'button' => '',
                ],
                'why' => [
                    'shared' => 'home.why',
                    'fit' => 'esc',
                    'variant' => 'row',
                    'phone_carousel' => true,
                    'hide_text_on_mobile' => true,
                    'eyebrow' => 'Why Choose Us',
                    'heading' => 'The Difference Behind Our Luxury Scotland Journeys',
                    'paragraphs' => [
                        'Most travelers arrive in Scotland with the same concern—after months of planning, will the trip actually live up to expectations? Wrong hotels, rushed itineraries, tourist crowds, unfamiliar roads. We handle every detail entirely, so you experience Scotland authentically. Every journey is guided by native Scots who know this land intimately—its hidden roads, best-kept secrets, and the moments that linger long after you return home.',
                        'Over 500 private luxury journeys crafted. Fifteen years of excellence. A 4.9-star rating from guests worldwide—not because we try to impress, but because we genuinely care.',
                    ],
                    'button' => 'Get Instant Quote',
                    'image' => $image('2026/06/luxury-why-right', 'A guide opening the door of a private minibus for guests beneath a golden Highland peak', 1300, 725),
                    'items' => [
                        ['icon' => 'car', 'title' => 'Premium Chauffeur Service', 'text' => 'Your dedicated driver handles all logistics and navigation. Enjoy complete peace of mind.'],
                        ['icon' => 'flag-outline', 'title' => 'Planned By Locals', 'text' => 'Native Scottish experts craft every detail—hidden gems, exclusive access, unforgettable moments.'],
                        ['icon' => 'users', 'title' => 'Exclusive Access', 'text' => 'Private estates, after-hours visits, doors closed to the public. Experiences others simply cannot have.'],
                        ['icon' => 'map-fold', 'title' => 'Your Journey Only', 'phone_first' => true, 'text' => 'We limit private clients each season—so every journey gets our full attention and expertise.'],
                    ],
                ],
                'benefits' => [
                    'fit' => 'esc',
                    'type' => 'benefits',
                    'tone' => 'lux',
                    'hide_text_on_mobile' => true,
                    'eyebrow' => 'Relax And Explore',
                    'heading' => 'How We Make Travel Effortless',
                    'text' => 'Explore Scotland stress-free. We take care of every detail, including transport, stays, and experiences, so you enjoy every moment.',
                    'us' => [
                        'badge' => '456+ Five-Star Travelers',
                        'title' => 'With DreamTrips Scotland',
                        'items' => [
                            ['title' => 'Expertly Planned Routes', 'text' => 'Thoughtfully designed by local Scotland experts.'],
                            ['title' => 'Exclusive Access', 'text' => 'Enjoy special experiences and priority entry at top attractions.'],
                            ['title' => 'Bespoke Luxury Experiences', 'text' => 'Curated accommodations and handpicked high-end activities.'],
                            ['title' => 'Premium Chauffeur & Guide', 'text' => 'Your driver-guide handles everything while you relax.'],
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
                    'variant' => 'marquee',
                    'eyebrow' => 'Gallery',
                    'heading' => 'Discover the Best of Scotland',
                    'text' => 'An inside look at the landscapes, culture, and unforgettable experiences that await you on our expertly guided journeys.',
                    // The photos drift past in this order on the old page.
                    'items' => [
                        ['title' => 'Glencoe Valley', 'image' => $image('2026/06/glencoe-valley', 'Walkers in Glencoe Valley')],
                        ['title' => 'Edinburgh Castle', 'image' => $image('2026/06/edinburgh-castle', 'Visitors with backpacks walking across the cobbles towards Edinburgh Castle')],
                        ['title' => 'Isle of Skye', 'image' => $image('2026/06/isle-of-skye', 'A tour group on the Isle of Skye')],
                        ['title' => 'Neist Point Lighthouse', 'image' => $image('2026/05/scotland-tours-3', 'Neist Point Lighthouse on the Isle of Skye')],
                        ['title' => 'Loch Lomond', 'image' => $image('2026/06/loch-lomond', 'A tour group beside Loch Lomond')],
                        ['title' => 'Castle Stalker', 'image' => $image('2026/06/castle-stalker', 'Walkers near Castle Stalker')],
                    ],
                ],
                'reviews' => [
                    'fit' => 'esc',
                    'type' => 'group-reviews',
                    'tone' => 'dark',
                    'eyebrow' => 'Testimonials',
                    'heading' => 'What Our Guests Say',
                    'rating' => $google,
                    // The old page plays a YouTube video above the heading (not on phones); the photo is a still from it.
                    'video_id' => 'VEgYa9z4-s4',
                    'image' => $image('2025/05/glenfinnan-viaduct', 'The Jacobite steam train crossing the Glenfinnan Viaduct', 1920, 1080),
                    'items' => [
                        ['name' => 'Sandra & William T.', 'label' => 'Private Anniversary Journey · 7 Days', 'quote' => 'My husband surprised me with this trip for our 30th anniversary and I was speechless from start to finish. The attention to detail was unlike anything we have ever experienced — flowers in our room at every property, a private sunset cruise on Loch Lomond, and a guide who somehow knew exactly when to speak and when to simply let Scotland do the talking.'],
                        ['name' => 'Patricia H.', 'label' => 'Solo Private Luxury Tour · 6 Days', 'quote' => 'As someone who had always dreamed of Scotland but feared the logistics of travelling there alone, this was the perfect answer. I never once felt like a solo traveller — I felt like a guest. Every morning I woke up knowing exactly what extraordinary thing awaited me that day. That peace of mind alone was worth every penny.'],
                        ['name' => 'The Morrison Family', 'label' => 'Family Luxury Tour · 9 Days', 'quote' => 'We brought three generations of our family to Scotland — grandparents, parents, and two teenage grandchildren — and somehow every single one of us was completely captivated. The guides made history come alive for the children while keeping the experience genuinely luxurious for the adults. A near impossible balance, pulled off perfectly.'],
                    ],
                ],
                'faq' => [
                    'fit' => 'esc',
                    'type' => 'faq-image',
                    'min_h' => 883,
                    'eyebrow' => 'Travel FAQs',
                    'heading' => 'Frequently Asked Question',
                    'items' => [
                        ['q' => 'What makes DreamTrips Scotland different from other tour companies?', 'a' => 'We’re Scottish-founded and locally-run. Our expert guides craft bespoke itineraries that go beyond the tourist trail, opening exclusive doors—private estates, after-hours visits, VIP experiences. 15+ years, 500+ luxury journeys, 4.9-star rating.'],
                        ['q' => 'Can I customize my tour itinerary?', 'a' => 'Completely. Every luxury tour is 100% customizable—built around your interests, pace, and preferences. Nothing is fixed or templated.'],
                        ['q' => "What's included in the tour packages?", 'a' => 'Premium chauffeur-guide, fully customized itinerary, 5-star accommodations, exclusive experiences, personal concierge support, and all logistics handled.'],
                        ['q' => 'How far in advance should I book?', 'a' => 'We recommend 8-12 weeks for optimal planning, but we accommodate shorter timelines for available dates. Early booking secures preferred accommodations and experiences.'],
                        ['q' => 'Is Scotland safe for tourists?', 'a' => 'Scotland is one of the safest travel destinations in the world. Your dedicated guide knows the best areas and handles all navigation for complete peace of mind.'],
                    ],
                ],
                // The closing band is the lattice band of "custom_cta" with a red glow in its corner and plain-text reassurances.
                'closing' => [
                    'shared' => 'shared.custom_cta',
                    'type' => 'custom-cta',
                    'fit' => 'sgt',
                    'tone' => 'lux',
                    'glow' => 'red',
                    'one_line_on_phone' => true,
                    'heading_id' => 'closing-heading',
                    'min_h' => 513,
                    'eyebrow' => 'Bespoke Scotland Tours',
                    'heading' => 'Plan Your Luxury Scotland Tour',
                    'text' => 'Let Scotland’s stories become yours. Our team of native experts is ready to craft something extraordinary — crafted entirely around you.',
                    'trust' => [
                        ['text' => 'No commitment required'],
                        ['text' => 'Response within 24 hours'],
                        ['text' => '15 years of expertise'],
                    ],
                    'button' => 'Start Planning',
                ],
            ],
        ],
    ];
};

<?php

/*
 * The Group Tours landing page (/group-tours), copied from https://dreamtripsscotland.com/group-tours/ on the owner's request
 * (text from the live page, layout from the owner's full-page screenshot). It reuses the Small Group Tours layout ('fit' => 'sgt').
 * Figures and photos are listed in docs/reference/CONTENT_TO_CONFIRM.md and IMAGE_CREDITS.md.
 * Pack prices and countdowns come from the packages.
 */
return function (Closure $image): array {
    $google = 'Excellent • 456+ Reviews on Google';

    return [
        'group-tours' => [
            'title' => 'Group Tours',
            'seo_title' => 'Group Tours Scotland | Dream Trips Scotland',
            'meta_description' => 'Private group tours of Scotland for families, friends and teams: expert guides, handpicked stays and a driver. Request a free quote.',
            'sections' => [
                // No view: switches the page to the landing header and footer (no menu). Switch it off in the admin to bring them back.
                'landing' => [
                    'tagline' => 'Save up to $1000 on unforgettable Scotland tours.',
                    'button' => 'Start Your Adventure',
                    'mobile_tagline' => 'Save $1000 Off',
                    'sticky_text' => 'Save up to $1,000 on Group Tours',
                    'logo' => $image('2026/05/logo-2-1-69045eacaeb76', 'Dream Trips Scotland', 201, 87),
                ],
                'hero' => [
                    'badge' => 'Trusted by 6,200+ Group Leaders Since 2010',
                    'badge_icon' => 'flag',
                    'heading' => 'Enjoy Scotland Together –',
                    'highlight' => 'Crafted Group Tours',
                    'text' => 'Journey through mist-covered highlands, ancient castles, and legendary lochs with your group. Our guided tours handle all the logistics — no planning stress, just the real Scotland unfolding around you.',
                    'stats' => [
                        ['value' => '500+', 'label' => 'Group Journeys'],
                        ['value' => '4.9', 'label' => 'Guest Rating'],
                        ['value' => '7', 'label' => 'Days Support'],
                    ],
                    'image' => $image('2026/06/group-tours-hero', 'A group of travellers cheering at sunset beside the Old Man of Storr on the Isle of Skye', 1920, 1071),
                    'fit' => 'sgt',
                    'panel' => 'quiz',
                    'quiz_heading' => 'Begin Your Scotland Journey Today',
                ],
                'stats' => [
                    'type' => 'figures',
                    'hide_on_mobile' => true,
                    'items' => [
                        ['icon' => 'car', 'value' => '6,200+', 'label' => 'Groups Explored Scotland'],
                        ['icon' => 'flag-outline', 'value' => '15+', 'label' => 'Years of Scotland Expertise'],
                        ['icon' => 'users', 'value' => '12', 'label' => 'Passionate Local Guides'],
                        ['icon' => 'map-pin', 'value' => '214', 'label' => 'Handpicked Scotland Locations'],
                    ],
                ],
                'about' => [
                    'type' => 'split',
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Scotland With Us',
                    'heading' => 'Scotland\'s Most Trusted Group Tour Experts',
                    'quote' => '“We don\'t just show you Scotland — we help you create unforgettable memories with your group.”',
                    'paragraphs' => ['We design group experiences tailored to your interests. Whether it’s a family reunion, corporate retreat, or milestone celebration, every route is carefully planned so you can focus on what matters — enjoying Scotland.'],
                    'bullets' => [
                        'Handpicked destinations for group experiences',
                        'Expert guides with deep Scotland knowledge',
                        'Fully customizable — we handle all logistics',
                        'Any group size — intimate or large organizations',
                    ],
                    'button' => 'Start My Free Quote',
                    'image' => $image('2026/05/scotland-tours-5-1', 'A group of walkers beside a Scottish loch with Eilean Donan Castle behind', 1270, 714),
                    'image_side' => 'left',
                    'tone' => 'white',
                    'fit' => 'sgt',
                ],
                'journeys' => [
                    'type' => 'guided-journeys',
                    'bullet_image' => 'images/icons/group-flag.png',
                    'eyebrow' => 'Group Favorites',
                    'heading' => 'Our Most Popular Group Tours',
                    'text' => 'Choose the group experience that fits your needs. From corporate team retreats to family reunions, we design customized itineraries that bring your people together in Scotland.',
                    'image' => $image('2026/05/scotland-bg', '', 1920, 700),
                    'label' => 'Custom Built Itinerary',
                    'button' => 'Get Quote',
                    'items' => [
                        [
                            'title' => 'Family Group Tours', 'reviews' => 115,
                            'text' => 'Create lasting memories with your loved ones on a Scotland adventure designed around your family’s pace and interests.',
                            'bullets' => ['Expert Local Guides', 'Flexible Daily Schedule', 'Multi-generational friendly activities'],
                            'image' => $image('2026/06/family-group-tours', 'A family group walking together on a Scottish hillside', 900, 502),
                        ],
                        [
                            'title' => 'Corporate Group Retreats', 'reviews' => 213,
                            'text' => 'Strengthen team bonds and boost morale with an expertly guided Scottish experience tailored to your team’s goals.',
                            'bullets' => ['Expert Local Guides', 'Team-building focused activities', 'Professional logistics & support'],
                            'image' => $image('2026/06/corporate-group-retreats', 'A team of colleagues on a guided Scottish retreat', 900, 502),
                        ],
                        [
                            'title' => 'Customized Group Tours', 'reviews' => 190,
                            'text' => 'Whether it’s a milestone, club outing, or group, we create a bespoke Scottish journey tailored to your vision.',
                            'bullets' => ['100% Customizable', 'Personal Travel Concierge', 'Seamless Logistics & Support'],
                            'image' => $image('2026/06/customized-group-tours', 'A group enjoying a customised tour of Scotland', 900, 502),
                        ],
                    ],
                ],
                'packages' => [
                    'type' => 'package-grid',
                    'eyebrow' => 'Explore Together',
                    'heading' => 'Top Rated Group Tours',
                    'text' => 'Choose the travel style that suits you — each one carefully designed for comfort, ease, and unforgettable Scottish experiences. At Dream Trips Scotland, we offer three exceptional ways to explore this remarkable country, making it simple for you and your loved ones to travel exactly your way.',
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
                    'eyebrow' => 'Personalized Travel Plans',
                    'heading' => 'Don’t See the Right Tour for Your Group?',
                    'text' => 'Tell us about your group and vision — we’ll craft the perfect Scottish adventure tailored to your needs.',
                    'trust' => [
                        ['icon' => 'users', 'text' => 'Scotland Travel Experts'],
                        ['icon' => 'check-circle', 'text' => 'Fully Customized Tours'],
                        ['icon' => 'headset', 'text' => '7 Days Customer Support'],
                        ['icon' => 'thumbs-up', 'text' => 'Stress-Free Planning'],
                    ],
                    'button' => 'Request a Custom Tour',
                ],
                'payments' => [
                    'shared' => 'home.payments',
                    'fit' => 'esc',
                    'eyebrow' => 'Find Your Style',
                    'heading' => 'Simple Secure Payments No Worries Ever',
                    'text' => 'Whether you’re traveling with friends, family, or colleagues — our flexible group payment options make booking your Scotland tour simple, straightforward, and completely hassle-free for everyone involved.',
                    'button' => 'Get Your Exclusive Deal Now!',
                    'items' => [
                        ['icon' => 'phone-device', 'title' => 'No More Payment Headaches', 'text' => 'Let each traveler pay securely online no more chasing or managing group payments.'],
                        ['icon' => 'shield', 'title' => 'Secure & Convenient', 'text' => 'Fast, safe, and hassle-free transactions so you can book with complete confidence.'],
                        ['icon' => 'bookmark', 'title' => 'Instant Booking Confirmation', 'text' => 'Once your group is finalized, your booking is confirmed immediately — no back and forth needed.'],
                        ['icon' => 'cash', 'title' => 'Flexible Payment Options', 'text' => 'Multiple secure payment options available to suit every traveler in your whole group.'],
                    ],
                ],
                'why' => [
                    'shared' => 'home.why',
                    'fit' => 'esc',
                    'eyebrow' => 'Built on Trust',
                    'heading' => 'Why Travellers Choose Our Group Tours',
                    'text' => 'Our reputation is built entirely on one thing — the unforgettable experiences our travelers come home raving about.',
                    'button' => 'Star Your Journey Now',
                    'short_cards' => true,
                    'image' => $image('2026/05/scotland-tours-8', 'A Dream Trips Scotland coach with a group of travellers on a Highland road', 1300, 731),
                    'items' => [
                        ['icon' => 'flag-outline', 'title' => 'Your Group, Your Pace', 'text' => 'Travel with your group at your pace, not a stranger’s itinerary.'],
                        ['icon' => 'users', 'title' => 'Perfectly Paced Days', 'text' => 'Enough time to explore, never rushed from place to place'],
                        ['icon' => 'headset', 'title' => 'Everything Taken Care Of', 'text' => 'We handle everything. You enjoy every moment.'],
                        ['icon' => 'why-pricing', 'title' => 'Flexibility Where It Matters', 'text' => 'Room for spontaneous stops and personal touches along the way.'],
                    ],
                ],
                'benefits' => [
                    'type' => 'benefits',
                    'eyebrow' => 'Expert-Led Journeys',
                    'heading' => 'The Benefits of Traveling With Us',
                    'text' => 'Leave the planning to us. From seamless transportation and handpicked accommodations to expert local guides, every detail is carefully arranged so you can focus on experiencing the very best of Scotland.',
                    'us' => [
                        'badge' => '456+ Five-Star Travelers',
                        'title' => 'With Dreamtrips Scotland',
                        'items' => [
                            ['title' => 'Expertly Planned Routes', 'text' => 'Thoughtfully designed by local Scotland experts.'],
                            ['title' => 'Exclusive Access', 'text' => 'Enjoy special experiences and priority entry at top attractions.'],
                            ['title' => 'Private Group Tours', 'text' => 'Exclusive itineraries crafted just for your chosen group.'],
                            ['title' => 'Authenthic Scotland Eperience', 'text' => 'Enjoy authentic experiences in a group setting.'],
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
                    'fit' => 'sgt',
                    'hide_on_mobile' => false,
                    'eyebrow' => 'Travel Moments',
                    'heading' => 'Discover the Best of Scotland',
                    'text' => 'Scotland has a way of taking your breath away around every corner. These are just a few of the moments our group tour guests have experienced — and yours could be next.',
                ],
                'reviews' => [
                    'type' => 'group-reviews',
                    'eyebrow' => 'Trusted by Travelers',
                    'heading' => 'What Our Guests Say',
                    'rating' => $google,
                    'label' => 'Group Tour',
                    'image' => $image('2026/06/group-tours-reviews', '', 1920, 1071),
                    'items' => [
                        ['name' => 'Sarah T.', 'quote' => 'Our Scotland group trip was flawlessly organized from start to finish. Every detail was taken care of, letting us fully enjoy the journey. Our guide was exceptional and brought every stop to life. We returned home with unforgettable memories and stories to share.', 'image' => $image('2026/05/jen-san-fillippo', '', 128, 128)],
                        ['name' => 'Daniel C.', 'quote' => 'This was the perfect way to experience Scotland together. Every detail was handled so smoothly, allowing us to simply enjoy the journey. Our guide was outstanding and made every stop feel special. We returned home with incredible memories and stories to share.', 'image' => $image('2026/05/cindy-rigoli', '', 128, 128)],
                        ['name' => 'Emily R.', 'quote' => 'An unforgettable group experience from start to finish. The itinerary was well planned, the pace was perfect, and our guide made Scotland feel alive with stories and insight. It felt effortless, meaningful, and truly memorable for everyone in our group.', 'image' => $image('2026/05/brendan-tolley', '', 128, 128)],
                    ],
                ],
                'closing' => [
                    'image' => $image('2026/06/scotland-3', 'Pale Scottish mountain skyline'),
                    'heading' => 'Create Unforgettable Moments Together',
                    'eyebrow' => 'More Than a Destination',
                    'paragraphs' => [
                        'The best group tours aren’t just about the destinations — they’re about strengthening bonds with the people who matter most. A shared laugh at a Highland whisky tasting. A family photo at an ancient castle. A team breakthrough during a guided adventure. Our custom group tours are designed entirely around those moments that define your journey together.',
                        'Ready to plan your group’s Scottish adventure?',
                    ],
                    'trust' => ['Secure booking', 'Free quote', '5 star Rated'],
                    'one_line_on_phone' => true,
                    'button' => 'Plan My Group Tour',
                ],
            ],
        ],
    ];
};

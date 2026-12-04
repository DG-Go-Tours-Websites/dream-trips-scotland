<?php

/*
 * Blocks used on several pages. A page reuses one with ['shared' => 'shared.steps'];
 * "payments", "why", "articles" and the survey wording are shared from the home page.
 */
return fn (Closure $image): array => [
    'shared' => [
        'title' => 'Shared blocks',
        'sections' => [
            // The two mega menus in the header (no page view: the header draws it).
            'menu' => [
                'coach' => [
                    'heading' => 'Explore More of Scotland with Our Exclusive Tours!',
                    'items' => [
                        ['title' => 'Scotland Tours', 'url' => '/scotland-tour', 'image' => $image('2025/10/screen-2x-2-2-6902efea5fd02-1-6902f01f88b89', 'Castle tower on a green headland above the sea', 541, 243), 'text' => 'Experience the best of Scotland with expertly curated tours showcasing its castles, lochs, Highlands, and vibrant cities — all designed for effortless, memorable travel.'],
                        ['title' => 'Scotland and Ireland Tours', 'url' => '/scotland-and-ireland', 'image' => $image('2025/10/inveraray-castle-1-6904518e4ac78', 'Inveraray Castle among trees', 541, 243), 'text' => 'Discover the timeless allure of Scotland and Ireland with curated tours through historic cities, legendary castles, and breathtaking landscapes — crafted for comfort, culture, and lasting memories.'],
                    ],
                    // Package addresses (the part after /package/) and the wording shown for each, in order.
                    'packages' => [
                        ['slug' => 'the-emerald-highland-experience', 'label' => 'The Emerald & Highland Experience'],
                        ['slug' => 'scotland-in-a-snapshot', 'label' => 'Scotland in a Snapshot Package'],
                        ['slug' => 'scotland-explorer', 'label' => 'Scotland Explorer'],
                        ['slug' => 'celtic-capitals-coastal-legends', 'label' => 'Celtic Capitals & Coastal Legends'],
                        ['slug' => 'castles-cliffs-celtic-dreams', 'label' => 'Castles, Cliffs & Celtic Dreams'],
                        ['slug' => 'highland-roads-emerald-shores', 'label' => 'Highland Roads & Emerald Shores'],
                    ],
                ],
                'about' => [
                    'items' => [
                        ['title' => 'Meet The Team', 'url' => '/travel-agents', 'image' => $image('2025/10/conversionx-team-at-sunset-castle', 'The team standing in front of a castle at sunset', 535, 243), 'focus' => 'right', 'text' => 'Are you ready to treat yourself to the vacation you truly deserve? We’re here to answer any questions or queries you may have.'],
                        ['title' => 'Testimonial', 'url' => '/testimonial', 'image' => $image('2025/10/scottish-highlands-2-6904590994a98', 'A road winding through a Highland glen', 535, 243), 'text' => 'Hear from travellers who’ve experienced the magic of our tours and discovered why exploring with us is the journey of a lifetime.'],
                        ['title' => 'Terms and Conditions', 'url' => '/terms-and-conditions', 'image' => $image('2025/10/untitled-design-22-690459099addd', 'Waterfalls over rocks at the Fairy Pools', 535, 243), 'text' => 'Read our Terms and Conditions to understand the guidelines, policies, and important information for booking and travelling with us.'],
                    ],
                ],
            ],
            // Large page opening used on tour and about pages. "panel" is quiz or form.
            'highlights' => [
                'items' => [
                    ['icon' => 'shield', 'title' => 'Safety First', 'text' => 'Your safety is our top priority. We ensure that all our tours adhere to the highest safety standards.'],
                    ['icon' => 'flag', 'title' => 'Certified Guides', 'text' => 'Our guides are fully trained and certified in first aid and safety protocols.'],
                    ['icon' => 'users', 'title' => 'Best Deals', 'text' => 'Our packages are pocket friendly and fun filled. We ensure that you enjoy every moment.'],
                ],
            ],
            'classic_hero' => [
                'type' => 'hero',
                'variant' => 'classic',
                'heading' => 'Discover the Best Value',
                'highlight' => 'Vacation to Scotland',
                'text' => 'Explore 100s of Deals Today',
                'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                'review' => [
                    'title' => 'Rockstar Stephanie 🤘',
                    'quote' => 'We worked with Stephanie and she was absolutely amazing. I started this journey with her back in December to plan our perfect trip. Stephanie was so patient and supportive with all of back & forth phone calls & emails & texts messages. She went above & beyond to try and make our trip of a lifetime possible. Thank you Stephanie, we\'ll be calling in the future for another getaway.. Heather',
                ],
            ],
            'custom_cta' => [
                'type' => 'custom-cta',
                'eyebrow' => 'Crafted For You',
                'heading' => 'Find Your Perfect Coach Tour',
                'text' => 'Every great Scotland trip starts with a conversation. Tell us your dates, interests, and dream moments — we’ll build the perfect itinerary around you.',
                'trust' => [
                    ['icon' => 'users', 'text' => 'Scotland Travel Experts'],
                    ['icon' => 'check-circle', 'text' => 'Fully Customized Tours'],
                    ['icon' => 'headset', 'text' => '24/7 Travel Support'],
                    ['icon' => 'thumbs-up', 'text' => 'Stress-Free Planning'],
                ],
                'button' => 'Request a Custom Tour',
            ],
            'steps' => [
                'eyebrow' => 'Easy Steps',
                'heading' => '3 Easy Steps to Book Your Scotland Tour',
                'text' => 'Follow these three easy steps to choose your package, customize your trip, and get ready for an unforgettable adventure.',
                'items' => [
                    ['icon' => 'step-quote', 'title' => 'Get Your Free Quote', 'text' => 'Tell us your travel plans and preferences.'],
                    ['icon' => 'step-itinerary', 'title' => 'Review Your Itinerary', 'text' => 'Receive a personalized itinerary and pricing, tailored just for you.'],
                    ['icon' => 'step-travel', 'title' => 'Travel with Confidence', 'text' => 'We handle hotels, transport, and experiences—so you simply arrive and enjoy Scotland.'],
                ],
                'button' => 'Start Your Scotland Dream Trip',
            ],
            'stories' => [
                'heading' => 'Excellent',
                'count' => 'Based on 456 reviews',
                'context' => 'stories',
            ],
            'assurances' => [
                'items' => [
                    ['icon' => 'headset', 'title' => '24/7 Customer Support'],
                    ['icon' => 'calendar', 'title' => 'Customizable Itineraries'],
                    ['icon' => 'shield', 'title' => 'Safety First Approaches'],
                    ['icon' => 'users', 'title' => 'Experienced Local Guides'],
                ],
            ],
            'customer_reviews' => [
                'type' => 'customer-reviews',
                'heading' => 'What Our Customers Are Saying',
                'context' => 'customers',
            ],
        ],
    ],
];

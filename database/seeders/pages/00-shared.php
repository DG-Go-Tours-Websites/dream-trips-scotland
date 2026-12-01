<?php

/*
 * Blocks used on several pages. A page reuses one with ['shared' => 'shared.steps'];
 * "payments", "why", "articles" and the survey wording are shared from the home page.
 */
return fn (Closure $image): array => [
    'shared' => [
        'title' => 'Shared blocks',
        'sections' => [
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
                    ['icon' => 'mail', 'title' => 'Get Your Free Quote', 'text' => 'Tell us your travel plans and preferences.'],
                    ['icon' => 'search', 'title' => 'Review Your Itinerary', 'text' => 'Receive a personalized itinerary and pricing, tailored just for you.'],
                    ['icon' => 'check-circle', 'title' => 'Travel with Confidence', 'text' => 'We handle hotels, transport, and experiences—so you simply arrive and enjoy Scotland.'],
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

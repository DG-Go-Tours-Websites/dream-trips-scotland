<?php

/* About Us and the two staff pages. Staff themselves are seeded by ContentSeeder. */
return fn (Closure $image): array => [
    'about-us' => [
        'title' => 'About Us',
        'seo_title' => 'About us | Dream Trips Scotland',
        'meta_description' => 'Meet Dream Trips Scotland: expert planning, knowledgeable guides and personalised Scotland vacations, from chauffeur-driven journeys to coach tours.',
        'sections' => [
            'hero' => [
                'badge' => 'Explore 100s of Deals Today',
                'badge_icon' => 'car',
                'heading' => 'About',
                'highlight' => 'Dream Trips Scotland',
                'text' => 'At DreamTripsScotland, we are passionate about creating unforgettable Scottish journeys, combining breathtaking landscapes, rich history, and authentic local experiences with expert planning and personalized service.',
                'image' => $image('2026/05/scotland-tours-2', 'Scottish castle beside a loch', 1920, 1000),
                'panel' => 'quiz',
            ],
            'highlights' => ['shared' => 'shared.highlights'],
            'welcome' => [
                'type' => 'split',
                'heading' => 'Welcome To The Best Travel Deals In Scotland',
                'paragraphs' => [
                    'DreamTripsScotland.com is a renowned travel company committed to customer satisfaction and offering unique, personalized experiences. We take pride in guiding our guests beyond the typical tourist routes, offering a deeper exploration of Scotland’s beauty and culture. Understanding that a trip to Scotland may be a once-in-a-lifetime experience for many, we strive for excellence in every aspect of our service. We uphold rigorous standards for all accommodations and attractions to ensure they meet our high expectations before becoming part of our trusted network. Our business thrives on the belief that a memorable vacation will inspire guests to recommend us to others.',
                    'Behind the scenes, DreamTripsScotland is powered by a team of passionate professionals, including expert tour planners, experienced drivers, and knowledgeable guides, all dedicated to making your Scottish vacation exceptional. Join us to uncover the authentic beauty of Scotland, crafted by those who know and love it best.',
                ],
                'button' => 'Get Instant Quote',
                'image' => $image('2026/06/discover-scotland-the-stress-free-way', 'Travellers walking through a Highland village', 900, 980),
                'image_side' => 'right',
                'tone' => 'wash',
            ],
            'story' => [
                'type' => 'split',
                'heading' => 'About Dream Trips Scotland',
                'quote' => '“At Dream Trips Scotland, we believe the best journeys leave lasting memories.”',
                'paragraphs' => [
                    'Welcome to DreamTripsScotland, your gateway to discovering Scotland’s majestic landscapes and rich heritage. Founded by passionate locals, our company is dedicated to offering bespoke travel experiences that uncover Scotland’s hidden gems. Our mission is to provide each guest with an unforgettable journey, guided by knowledgeable and friendly experts who bring the true spirit of Scotland to life.',
                    'Our tours cater to a variety of tastes and interests, from luxurious chauffeur-driven journeys to family-friendly adventures and immersive historical explorations. Each tour is fully customizable, ensuring a personalized experience that perfectly aligns with your travel goals. We are committed to delivering the highest quality, meticulously planning every detail for a seamless and stress-free trip. This includes providing top-tier accommodations, transport, and thoughtfully crafted itineraries that guarantee comfort and excellence throughout your adventure.',
                ],
                'button' => 'Get Instant Quote',
                'image' => $image('2025/07/kensington-palace', 'Palace gardens with a lily pond', 900, 750),
                'image_side' => 'left',
                'tone' => 'white',
            ],
            'why' => [
                'shared' => 'home.why',
                'eyebrow' => '',
                'text' => 'No hidden costs. No overcrowded buses. No tourist traps. Just a carefully crafted Scotland experience designed around the things that matter most to you as a traveler.',
            ],
            'articles' => ['shared' => 'home.articles', 'eyebrow' => '', 'hide_on_mobile' => false],
            'payments' => ['shared' => 'home.payments', 'eyebrow' => ''],
            'testimonials' => [
                'heading' => 'What Our Guests Say',
                'rating' => 'Excellent • 456+ Reviews on Google',
                'context' => 'small-group',
            ],
            'steps' => ['shared' => 'shared.steps', 'eyebrow' => ''],
            'ready' => [
                'heading' => 'Ready to Start?',
                'paragraphs' => ['Experience Scotland’s spectacular landscapes, fascinating heritage, and vibrant culture on expertly planned tours.'],
                'button' => 'Get Free Quote',
                'image' => $image('2026/05/escorted-tours-1', '', 1920, 600),
            ],
        ],
    ],

    'meet-the-team' => [
        'title' => 'Meet The Team',
        'seo_title' => 'Meet The Team | Dream Trips Scotland',
        'meta_description' => 'Meet the Dream Trips Scotland travel consultants who help plan your Scotland vacation.',
        'sections' => [
            'hero' => [
                'variant' => 'banner',
                'heading' => 'Meet The Team',
                'text' => 'Explore 100s of Deals Today',
                'image' => $image('2025/06/60896-drumlanrig-castle-and-country-estate-large-6841987ec281e', 'Drumlanrig Castle and gardens', 1920, 900),
                'panel' => 'quiz',
            ],
            'team' => ['members_of' => 'meet-the-team', 'layout' => 'cards'],
        ],
    ],

    'travel-agents' => [
        'title' => 'Travel Agents',
        'seo_title' => 'Travel Agents | Dream Trips Scotland',
        'meta_description' => 'Our travel agents help you build a Scotland vacation from scratch. Read about them and request a free quote.',
        'sections' => [
            'hero' => [
                'badge' => 'Meet The Team',
                'badge_icon' => 'users',
                'heading' => 'Meet Our',
                'highlight' => 'Scotland Travel Agents',
                'text' => 'Our travel agents help you build your dream Scottish getaway from scratch, and know our Scotland tours inside and out.',
                'bullets' => ['A dedicated travel guide who knows our Scotland tours inside and out', 'Help building your Scottish getaway from scratch', 'Answers to any questions you may have'],
                'image' => $image('2023/12/untitled-design-51', 'Highland glen under a cloudy sky', 1920, 900),
                'panel' => 'quiz',
            ],
            'team' => ['members_of' => 'travel-agents', 'layout' => 'rows', 'heading' => 'Travel', 'highlight' => 'Agents', 'text' => 'Always near you'],
            'reviews' => ['type' => 'customer-reviews', 'context' => 'agents', 'label' => 'What travellers say about our agents'],
            'contact_cta' => [
                'type' => 'ready',
                'heading' => 'Contact Us Today',
                'paragraphs' => [
                    'Ready to treat yourself to the Scotland vacation you deserve? Contact us at Dream Trips Scotland! We’re here to answer any questions you may have.',
                    'We’ll help you build your dream Scottish getaway from scratch. You’ll be paired with a dedicated travel guide who knows our Scotland tours inside and out, ensuring a smooth and unforgettable experience from start to finish.',
                    'Click here to reach out, ask a question, or schedule a call to discuss our Scotland packages. We’ll provide all the details you need to plan your perfect trip. We can’t wait to hear from you!',
                ],
                'button' => 'Get Free Quote',
            ],
        ],
    ],
];

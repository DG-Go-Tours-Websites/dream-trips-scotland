<?php

/*
 * The Small Group Tours landing page (/small-group-tours), laid out from the owner's screenshot of
 * https://dreamtripsscotland.com/small-group-tours/. Figures and photos are listed in
 * docs/reference/CONTENT_TO_CONFIRM.md and IMAGE_CREDITS.md. Pack prices and countdowns come from the packages.
 */
return function (Closure $image): array {
    $google = 'Excellent • 456+ Reviews on Google';

    return [
        'small-group-tours' => [
            'title' => 'Small Group Tours',
            'seo_title' => 'Small Group Tours Scotland | Dream Trips Scotland',
            'meta_description' => 'Private small group tours of Scotland with expert guides, handpicked stays and a driver. Closer to Scotland, fewer crowds. Request a free quote.',
            'sections' => [
                // No view: switches the page to the landing header and footer (no menu). Switch it off in the admin to bring them back.
                'landing' => [
                    'tagline' => 'Save up to $1000 on unforgettable Scotland tours.',
                    'button' => 'Start Your Adventure',
                    'mobile_tagline' => 'Save $1000 Off',
                    'sticky_text' => 'Save up to $1,000 on Small Group Tours',
                    'logo' => $image('2026/05/logo-2-1-69045eacaeb76', 'Dream Trips Scotland', 201, 87),
                ],
                'hero' => [
                    'badge' => 'Trusted by 6,200+ Travelers Since 2010',
                    'badge_icon' => 'users',
                    'heading' => 'Small Group Tours',
                    'highlight' => 'Closer to Scotland, Fewer Crowds',
                    'text' => 'Explore Scotland with family or friends on a private small-group tour. More flexibility, more access, and a more personal experience—just your group, expert guidance, and Scotland’s best.',
                    'stats' => [
                        ['value' => '500+', 'label' => 'Small Group Journeys'],
                        ['value' => '4.9', 'label' => 'Guest Rating'],
                        ['value' => '7', 'label' => 'Days Support'],
                    ],
                    'image' => $image('2026/06/scotland-4', 'Walkers on a Highland ridge above a loch', 1920, 1080),
                    'fit' => 'sgt',
                    'panel' => 'quiz',
                    'quiz_heading' => 'Begin Your Scotland Journey Today',
                ],
                'stats' => [
                    'type' => 'figures',
                    'hide_on_mobile' => true,
                    'items' => [
                        ['icon' => 'car', 'value' => '6,200+', 'label' => 'Small Groups Explored Scotland'],
                        ['icon' => 'flag-outline', 'value' => '15+', 'label' => 'Years of Scotland Expertise'],
                        ['icon' => 'users', 'value' => '12', 'label' => 'Passionate Local Guides'],
                        ['icon' => 'map-pin', 'value' => '214', 'label' => 'Handpicked Scotland Locations'],
                    ],
                ],
                'about' => [
                    'type' => 'split',
                    'hide_on_mobile' => true,
                    'eyebrow' => 'Expertly Guided Scotland',
                    'heading' => 'Scotland\'s Premier Small Group Tour Experts',
                    'quote' => '"At Dream Trips Scotland, we make sure it stays with you forever."',
                    'paragraphs' => ['Scotland is best experienced with your people. Our small group tours offer expert guides, handpicked accommodations, and unforgettable experiences at your pace.'],
                    'bullets' => [
                        'Authentic Scotland beyond the tourist trail',
                        'Private driver so your group stays together in comfort',
                        'Personally guided by passionate Scotland experts',
                        'Stress-free travel with everything included',
                    ],
                    'button' => 'Start My Free Quote',
                    'image' => $image('2026/05/small-group', 'A small group of walkers on a Highland hillside', 1200, 1100),
                    'image_side' => 'left',
                    'tone' => 'white',
                    'fit' => 'sgt',
                ],
                'journeys' => [
                    'type' => 'guided-journeys',
                    'eyebrow' => 'Your Journey, Your Way',
                    'heading' => 'Our Most Popular Guided Journeys',
                    'text' => 'Discover the journeys your group chooses most. Our most popular guided experiences showcase the very best of Scotland, combining iconic sights, authentic local moments, and expertly crafted itineraries for an unforgettable trip.',
                    'image' => $image('2026/05/scotland-bg', '', 1920, 700),
                    'label' => 'Custom Built Itinerary',
                    'button' => 'Get Quote',
                    'items' => [
                        [
                            'title' => 'Family Scotland Tours', 'reviews' => 152,
                            'text' => 'Travel in premium comfort with your driver-guide on optimized routes for all ages.',
                            'bullets' => ['Expert Local Guides', 'Smooth & Hassle-Free Journey', 'Flexible Daily Schedule'],
                            'image' => $image('2026/06/family-scotland-tours', 'A family on a Scottish hillside', 900, 502),
                        ],
                        [
                            'title' => 'Senior Scotland Adventures', 'reviews' => 154,
                            'text' => 'Explore Scotland at a relaxed pace with friends, guided through iconic hidden gems.',
                            'bullets' => ['Expert Local Guides', 'Handpicked Boutique Stays', 'Authentic Local Experiences'],
                            'image' => $image('2026/06/senior-scotland-adventures', 'Friends enjoying a Scottish view together', 900, 502),
                        ],
                        [
                            'title' => 'Custom Private Tours', 'reviews' => 150,
                            'text' => 'Your trip, your way. Create a tailor-made Scotland adventure with expert guidance.',
                            'bullets' => ['100% Customizable', 'Personal Travel Concierge', 'Seamless Logistics & Support'],
                            'image' => $image('2026/06/custom-private-tours', 'A private tour group on a Highland road', 900, 502),
                        ],
                    ],
                ],
                'packages' => [
                    'type' => 'package-grid',
                    'eyebrow' => 'Handpicked for Quality',
                    'heading' => 'Top Rated Small Group Tours',
                    'text' => 'Handcrafted itineraries through Scotland’s most extraordinary landscapes, castles, and hidden corners—offering an intimate, unhurried journey designed for those who expect the very best.',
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
                    'heading' => 'Need a Tour Built Just for Your Small Group?',
                    'text' => 'Every great Scotland trip starts with a conversation. Tell us your group’s dates, interests, and dream moments — we’ll build the perfect itinerary around your people.',
                    'trust' => [
                        ['icon' => 'users', 'text' => 'Scotland Travel Experts'],
                        ['icon' => 'check-circle', 'text' => 'Fully Customized Tours'],
                        ['icon' => 'headset', 'text' => '7 Days Customer Support'],
                        ['icon' => 'thumbs-up', 'text' => 'Stress-Free Planning'],
                    ],
                ],
                'payments' => [
                    'shared' => 'home.payments',
                    'fit' => 'sgt',
                    'eyebrow' => 'Stress-Free Booking',
                    'heading' => 'Simple, Secure Payments. No Worries Ever.',
                    'items' => [
                        ['icon' => 'cash', 'title' => 'Flexible Payment Options', 'text' => 'Multiple secure payment options available to suit every traveler in your whole group.'],
                        ['icon' => 'bookmark', 'title' => 'Instant Booking Confirmation', 'text' => 'Once your group is finalized, your booking is confirmed immediately — no back and forth needed.'],
                        ['icon' => 'shield', 'title' => 'Secure & Convenient', 'text' => 'Enjoy fast, safe, hassle-free transactions so you can book with complete confidence and peace.'],
                        ['icon' => 'phone-device', 'title' => 'No More Payment Headaches', 'text' => 'Let each traveler pay securely online — no more chasing or managing group payments.'],
                    ],
                ],
                'why' => [
                    'shared' => 'home.why',
                    'fit' => 'sgt',
                    'eyebrow' => 'Authentic Scotland',
                    'heading' => 'Why Travelers Choose Our Small Group Tours',
                    'text' => 'Discover Scotland the way it was meant to be experienced—through intimate group journeys, expert local knowledge, and carefully crafted itineraries that go beyond the typical tourist route.',
                    'button' => 'Star Your Journey Now',
                    'image' => $image('2026/05/small-group-2', 'A small group of walkers at Urquhart Castle on Loch Ness', 1300, 731),
                    'items' => [
                        ['icon' => 'flag', 'title' => 'More Personal Experiences', 'text' => 'Smaller groups offer more flexibility, meaningful interactions, and personalized attention.'],
                        ['icon' => 'users', 'title' => 'Expert Local Guides', 'text' => 'Gain deeper insight into Scotland’s history, culture, and hidden gems from expert guides.'],
                        ['icon' => 'thumbs-up', 'title' => 'Meaningful Connections', 'text' => 'Share unforgettable experiences with your people in a relaxed setting for deeper bonding.'],
                        ['icon' => 'why-culture', 'title' => 'Authentic Scotland', 'text' => 'Discover iconic highlights and hidden treasures at a relaxed pace tailored to your group.'],
                    ],
                ],
                'benefits' => [
                    'type' => 'benefits',
                    'eyebrow' => 'Effortless Journeys',
                    'heading' => 'The Benefits of Traveling With Us',
                    'text' => 'Leave the planning to us. From seamless transportation and handpicked accommodations to expert local guides, every detail is carefully arranged so you can focus on experiencing the very best of Scotland.',
                    'us' => [
                        'badge' => '456+ Five-Star Travelers',
                        'title' => 'DreamTrips Scotland',
                        'items' => [
                            ['title' => 'Expertly Planned Routes', 'text' => 'Thoughtfully designed by local Scotland experts.'],
                            ['title' => 'Exclusive Access', 'text' => 'Enjoy special experiences and priority entry at top attractions.'],
                            ['title' => 'Small Group Sizes', 'text' => 'Intimate, curated groups for a better experience'],
                            ['title' => 'Authentic Scotland Experiences', 'text' => 'Enjoy authentic experiences in a small group setting.'],
                        ],
                        'button' => 'Start Your Journey Today',
                        'image' => $image('2026/05/customized-small-group-tours', 'A small group enjoying a boat trip on a Scottish loch', 1300, 726),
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
                    'eyebrow' => 'Plan With Confidence',
                    'heading' => 'Frequently Asked Questions',
                    'text' => 'Have questions about planning your perfect small group journey? Find answers below to the most common inquiries about customizing, booking, and experiencing your custom Scotland tour.',
                    'image' => $image('2026/05/small-group-3', 'Aerial view of St Andrews and its coastline', 1200, 1100),
                    'items' => [
                        ['q' => 'What makes Dream Trips Scotland different from other tour companies?', 'a' => 'We specialize in private small group tours for your family or friends—not public joiners. Expert guides, handpicked experiences, and itineraries built entirely around your group.'],
                        ['q' => 'Can I customize my tour itinerary?', 'a' => 'Absolutely. Every tour is 100% customizable. Tell us your interests, pace, and must-see spots, and we’ll build the perfect itinerary for your group.'],
                        ['q' => "What's included in the tour packages?", 'a' => 'Expert Guide & Private Driver, Handpicked Hotels & Custom Itinerary, and 24/7 Support & Concierge service throughout your trip.'],
                        ['q' => 'How far in advance should I book?', 'a' => 'We recommend booking 8-12 weeks ahead for better availability, but we accommodate shorter timelines when possible. Contact us for current availability.'],
                        ['q' => 'Is Scotland safe for tourists?', 'a' => 'Yes, Scotland is very safe and welcoming. Our expert guides know every destination intimately and ensure your group has a secure, enjoyable experience throughout.'],
                    ],
                ],
                'gallery' => [
                    'shared' => 'home.gallery',
                    'fit' => 'sgt',
                    'hide_on_mobile' => false,
                    'eyebrow' => 'Travel Moments',
                    'heading' => 'Discover the Best of Scotland',
                    'text' => 'Scotland has a way of taking your breath away around every corner. These are just a few of the moments our small group tour guests have experienced — and yours could be next.',
                ],
                'reviews' => [
                    'type' => 'group-reviews',
                    'eyebrow' => 'Trusted by Travelers',
                    'heading' => 'What Our Guests Say',
                    'rating' => $google,
                    'label' => 'Small Group Tour',
                    'image' => $image('2026/05/scotland-1', 'Misty Highland cliffs', 1920, 1080),
                    'items' => [
                        ['name' => 'Patricia K.', 'quote' => 'My family was nervous about planning a Scotland trip, but Dream Trips Scotland made it effortless. Our guide was knowledgeable, funny, and passionate. We discovered hidden gems we’d never have found on our own. Best family trip ever.', 'image' => $image('2026/05/jen-san-fillippo', '', 128, 128)],
                        ['name' => 'Michael B.', 'quote' => 'We’ve traveled across Europe with our friends, but this Scotland experience was special. Our private guide spent quality time with us at every stop. Eilean Donan Castle at sunrise— unforgettable. Highly recommend.', 'image' => $image('2026/05/cindy-rigoli', '', 128, 128)],
                        ['name' => 'David & Anne P.', 'quote' => 'Best decision we made. Our group got the authentic Scotland experience without the crowds. Our guide knew every local pub, hidden viewpoint, and story worth telling. Absolutely incredible from start to finish.', 'image' => $image('2026/05/brendan-tolley', '', 128, 128)],
                    ],
                ],
                'closing' => [
                    'image' => $image('2026/06/scotland-3', 'Pale Scottish mountain skyline'),
                    'heading' => 'Stop Dreaming. Start Planning. Your Scotland Adventure Awaits.',
                    'eyebrow' => 'More Than a Destination',
                    'paragraphs' => [
                        'Scotland has a way of staying with you long after you leave — in the misty glens you walked, the stories your guide shared, and the moments you never expected. Our small group tours are designed to give you exactly that. The kind of trip that changes the way you see the world.',
                        'Ready to experience it for yourself?',
                    ],
                    'trust' => ['Secure booking', 'Free quote', '5 star Rated'],
                    'one_line_on_phone' => true,
                    'button' => 'Plan My Scotland Tour',
                ],
            ],
        ],
    ];
};

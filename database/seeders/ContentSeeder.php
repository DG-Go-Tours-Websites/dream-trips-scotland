<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Articles, reviews, staff and FAQs. Existing records are left alone. */
class ContentSeeder extends Seeder
{
    private MediaLibrary $media;

    public function run(MediaLibrary $media): void
    {
        $this->media = $media;

        $this->articles();
        $this->testimonials();
        $this->team();
        $this->faqs();
    }

    private function image(string $source, string $alt = '', int $width = 600, int $height = 600): int
    {
        return $this->media->fromSource($source, $alt, $width, $height)->id;
    }

    /** Each article's address describes it. The old site's addresses (about Ireland) redirect here: see config/redirects.php. */
    private function articles(): void
    {
        $rows = [
            // new address => [title, image, the text file (named after the old address), search title if the title is too long]
            'top-10-must-see-destinations-in-scotland' => ['Top 10 Must-See Destinations in Scotland', '2025/05/isle-of-skye-1', 'breathtaking-road-trip-routes-to-explore-across-ireland', null],
            'guide-to-scottish-cuisine' => ['A Complete Guide to Scottish Cuisine: What to Eat on Your Tour', '2024/10/untitled-design-1-1', 'discover-irelands-hidden-gems-you-cant-miss', 'Scottish Cuisine: What to Eat on Your Tour'],
            'best-castles-in-scotland' => ['The Best Castles in Scotland: A Guide to Scotland’s Majestic Fortresses', '2025/05/eilean-donan-castle-2', 'the-10-best-ways-to-explore-ireland-like-a-local', 'The Best Castles in Scotland'],
        ];

        foreach ($rows as $slug => [$title, $source, $file, $searchTitle]) {
            $body = file_get_contents(database_path("seeders/data/content/{$file}.html"));
            $summary = Str::limit(html_entity_decode(strip_tags(Str::before($body, '</p>'))), 152);

            Article::withTrashed()->firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'excerpt' => $summary,
                'meta_description' => $summary,
                'seo_title' => ($searchTitle ?? $title).' | Dream Trips Scotland',
                'body' => $body,
                'media_id' => $this->image($source, $title, 1200, 800),
                'published_on' => '2024-10-22',
            ]);
        }
    }

    private function testimonials(): void
    {
        // [name, line under the name, quote, photo]
        $guests = [
            'self-drive' => [
                ['Sarah L.', 'Self-Drive Tour', 'The level of detail in this self-drive tour plan was exceptional. Every accommodation was charming, and the driving instructions were precise. Driving up to Eilean Donan Castle at sunrise, with the freedom to linger, was unforgettable. Unmatched quality.', '2026/05/cindy-rigoli'],
                ['James D.', 'Self-Drive Tour', 'The decision to do a self-drive tour was brilliant. We had pure authentic Scotland at a pace that actually let us breathe it all in. Our pre-arrival guide and remote support pointed us to incredible local pubs and hidden viewpoints we’d have never found alone. Absolutely incredible.', '2026/05/brendan-tolley'],
                ['Emily S.', 'Self-Drive Tour', 'Taking a self-drive tour solo in Scotland was an incredible adventure. I had total freedom to pull over at every photogenic loch. The curated route ensured I didn’t miss a single hidden gem, and the remote support was reassuring. Best trip of my life.', '2026/05/jen-san-fillippo'],
            ],
            'chauffeur' => [
                ['Sarah L., Texas', 'Chauffeur Driven Tour', 'Traveling solo can feel daunting, but this private chauffeur tour changed everything for me. My driver made me feel completely safe and welcome from the very first day. He was funny, knowledgeable, and incredibly passionate about Scotland. Best trip of my life without question.', '2026/05/jen-san-fillippo'],
                ['James T.', 'Chauffeur Driven Tour', 'I have done many tours across Europe, but this chauffeur driven Scotland experience was on another level entirely. Having a private vehicle made such a difference — we had our driver’s undivided attention and the ultimate flexibility to stop whenever we wanted. Arriving at Eilean Donan Castle at sunrise, long before the tour buses, is something I will never forget.', '2026/05/cindy-rigoli'],
                ['Robert & Emily W.', 'Chauffeur Driven Tour', 'Booking a chauffeur driven tour was the best decision we ever made. No crowds, no waiting on a bus, just pure authentic Scotland at a pace that actually let us breathe it all in. Our private driver knew every local pub, every hidden viewpoint, and every story worth telling. Absolutely incredible.', '2026/05/brendan-tolley'],
            ],
            'coach' => [
                ['Jessica M.', 'Coach Tour', 'Traveling solo can feel daunting, but this premium coach tour changed everything for me. The comfortable seating and relaxed atmosphere made it so easy to mingle, and several of us became genuine friends on the very first day. The driver-guide was funny, knowledgeable, and incredibly passionate about Scotland. It was simply the absolute best trip of my life without question.', null],
                ['Thomas R.', 'Coach Tour', 'I have done many tours across Europe, but this Scotland coach experience was on another level entirely. The panoramic windows on the luxury bus gave us breathtaking views of the Highlands all day without us having to worry about the roads. Rolling up to Eilean Donan Castle while listening to our guide’s fascinating history is something I will never forget.', null],
                ['Mark L.', 'Coach Tour', 'Booking a premium coach tour was the best decision we ever made. There was no stress about driving, navigating, or parking—just pure authentic Scotland while we relaxed in total comfort. Our driver-guide knew exactly when to point out a hidden viewpoint and always had a fascinating local story worth telling along the route. The whole trip was just absolutely incredible.', null],
            ],
            'small-group' => [
                ['Patricia K., Ontario', 'Small Group Tour', 'Traveling solo can feel daunting but this small group tour changed everything for me. Sixteen of us became genuine friends within the first day. The guide was funny, knowledgeable, and incredibly passionate about Scotland. Best trip of my life without question.', '2026/05/jen-san-fillippo'],
                ['Michael B.', 'Small Group Tour', 'I have done many tours across Europe but this small group Scotland experience was on another level entirely. The group size made such a difference — our guide could actually spend real time with each of us. Eilean Donan Castle at sunrise is something I will never forget.', '2026/05/cindy-rigoli'],
                ['David & Anne P.', 'Small Group Tour', 'The small group size was the best decision we ever made. No crowds, no rushing, just pure authentic Scotland at a pace that actually let us breathe it all in. Our guide knew every local pub, every hidden viewpoint, and every story worth telling. Absolutely incredible.', '2026/05/brendan-tolley'],
            ],
        ];

        foreach ($guests as $context => $rows) {
            foreach ($rows as $order => [$name, $trip, $quote, $photo]) {
                $this->testimonial($context, $order, $name, [
                    'trip' => $trip,
                    'quote' => $quote,
                    'media_id' => $photo ? $this->image($photo, '', 80, 80) : null,
                ]);
            }
        }

        // [date, title, quote, name]
        $stories = [
            ['April 2025', 'Scotland Uncovered: A Journey Like No Other', '"An unforgettable experience! The breathtaking landscapes of Scotland were brought to life by DreamTripsScotland’s incredible guides and personalized itinerary."', 'Sarah Green'],
            ['March 2025', 'Magical Scotland: A Vacation to Remember', '"Every detail was perfectly arranged. Scotland’s beauty is unparalleled, and DreamTripsScotland made it all so easy and enjoyable."', 'James Carter'],
            ['February 2024', 'Unmatched Scotland Adventure: An Experience to Cherish', '"From the scenic beauty to the informative guides, DreamTripsScotland provided an adventure we’ll never forget. Highly recommend this trip!"', 'Emily Davis'],
            ['January 2025', 'Exploring Scotland’s Heart and Soul', '"The best tour I’ve ever had! DreamTripsScotland created a seamless experience with breathtaking sights and exceptional service throughout."', 'John Lewis'],
            ['October 2024', 'Scotland’s Majesty: A Dream Vacation Realized', '"Amazing from start to finish! DreamTripsScotland’s attention to detail, luxury service, and authentic experiences made this trip perfect."', 'Claire Williams'],
        ];

        foreach ($stories as $order => [$date, $title, $quote, $name]) {
            $this->testimonial('stories', $order, $name, ['date_label' => $date, 'title' => $title, 'quote' => $quote]);
        }

        // [name, date, stars as shown on the old site, quote, photo]
        $customers = [
            ['Sarah Montgomery', 'April 2025', 5, '“DreamTripsScotland offered an unforgettable experience. The guides were knowledgeable, the itinerary perfect. Highly recommend for anyone exploring Scotland!”', '2024/10/untitled-design'],
            ['David Williams', 'March 2024', 4, '“Our trip was extraordinary! Luxurious accommodations, stunning scenery, and excellent service. DreamTripsScotland exceeded all our expectations. Highly recommended!”', '2024/10/untitled-design-1'],
            ['Emma Thompson', 'September 2024', 5, '“A dream come true! Scotland was breathtaking, and DreamTripsScotland’s personalized service made everything flawless. We’ll definitely return!”', '2024/10/untitled-design-2'],
            ['John Smith', 'March 2022', 4, '“Fantastic service! Chauffeur-driven tours made relaxing easy. DreamTripsScotland took care of everything. It was an unforgettable journey!”', '2024/10/untitled-design-3'],
            ['Claire Roberts', 'August 2024', 4, '“The best trip ever! DreamTripsScotland’s detailed planning and knowledgeable guides gave us a truly enriching Scottish adventure. Incredible experience!”', '2024/10/untitled-design-4'],
        ];

        foreach ($customers as $order => [$name, $date, $rating, $quote, $photo]) {
            $this->testimonial('customers', $order, $name, [
                'date_label' => $date, 'rating' => $rating, 'quote' => $quote,
                'media_id' => $this->image($photo, '', 120, 120),
            ]);
        }

        // Quoted exactly as written by the customers. [name, date, title, quote, photo]
        $agents = [
            ['Heather from Seattle', 'Jan 2026', 'Rockstar Stephanie 🤘', 'We worked with Stephanie and she was absolutely amazing. I started this journey with her back in December to plan our perfect trip. Stephanie was so patient and supportive with all of back & forth phone calls & emails & texts messages. She went above & beyond to try and make our trip of a lifetime possible. Thank you Stephanie, we\'ll be calling in the future for another getaway.. Heather', '2026/02/hf-1'],
            ['Mark Stanton', 'Feb 2026', 'John Lee Cummins, Senior Travel Consultant', 'John Lee Cummins, our Dreams Trips Scotland Senior Travel Consultant, has been FABULOUS to work with. He as attentively developed a private 10-day chauffeured luxury van tour of Ireland and Scotland for our 6-person party. Working and communicating with us daily, alerting us to time sensitive conditions so not to impact out plant and audio/video links to provide us updates by the minute. Considering the outstanding and professional service John Lee has provided we are so confident the stass at Dream Trips Scotland will deliver us a most magnificent and memorable journey through Ireland and Scotland.', '2026/02/ms'],
            ['Rebecca Rankin', 'Jan 2026', 'Adam is amazing', 'Adam is amazing. It\'s been refreshing to work with someone who understands your travel concerns since we will have 6 children on this trip. Thank you Adam for helping to make this a trip of a lifetime.', '2026/02/rr'],
            ['Samantha Fife', 'Jan 2026', 'Olan is great', 'Olan is great! He truly treats your plans with care and puts a lot of effort into making sure you have the best trip.', '2026/02/samantha'],
        ];

        foreach ($agents as $order => [$name, $date, $title, $quote, $photo]) {
            $this->testimonial('agents', $order, $name, [
                'date_label' => $date, 'title' => $title, 'quote' => $quote,
                'media_id' => $this->image($photo, '', 120, 120),
            ]);
        }
    }

    private function testimonial(string $context, int $order, string $name, array $values): void
    {
        Testimonial::withTrashed()->firstOrCreate(compact('context', 'name'), $values + ['sort_order' => $order + 1]);
    }

    private function team(): void
    {
        $pages = [
            'meet-the-team' => [
                ['Jessica Murphy', 'I’m Jessica Murphy, your dedicated Senior Travel Consultant at DreamTripsScotland.', '2025/06/rectangle-3084-1-68419bf3a4df5'],
                ['Mark', 'Hi, I’m Mark, your go-to travel expert for an unforgettable Scottish adventure at DreamTripsScotland.', '2025/06/screenshot-2025-06-05-220329-6841a3f087d03'],
                ['Sophie', 'Hey, I’m Sophie, a travel consultant at DreamTripsScotland!', '2025/06/rectangle-3084-6841a6369c189'],
                ['Jasmine', 'Hi, my name is Jasmine, and I’m a Travel Consultant at DreamTripsScotland.', '2025/06/jasmine-1-6841a78814b0e'],
                ['Christy', 'Hi, I’m Christy, a travel consultant at DreamTripsScotland.', '2025/06/christy-1-6841a88621240'],
                ['Hannah', 'Hello! I’m Hannah, your personal travel expert at DreamTripsScotland.', '2025/06/hannah-1-6841ac0ec9967'],
                ['Darragh', 'Hi, I’m Darragh, a travel consultant with DreamTripsScotland.', '2025/06/screenshot-from-2025-01-08-21-44-30-1-6841ad922b66d'],
                ['Kyron', 'Hi! I’m Kyron, a travel agent here at DreamTripsScotland.', '2025/06/kyron-1-6841ad922cc9e'],
            ],
            'travel-agents' => [
                ['Mark', "Hi guys! My name is Mark, and I’m your travel consultant with a real passion for Scotland.\nI’m an avid golfer, and St Andrews is hands down….", '2026/04/mark'],
                ['Adam', 'Hi, I’m Adam, your dedicated guide to planning an unforgettable adventure with Dream Trips Scotland…', '2026/04/adam'],
                ['Stephanie', 'Hi! I’m Stephanie, your dedicated travel planner and proud Scotland enthusiast. I help turn travel dreams into unforgettable experiences by combining…', '2026/04/steph1'],
                ['Olan', 'Hi, I’m Olan, your helping hand to a perfect adventure at Dream Trips Scotland…', '2026/04/olan'],
                ['John Lee', 'John Lee here born and raised in Glasgow, Scotland, and an avid football (soccer) fan…', '2026/04/johnlee'],
                ['Jamie', 'Hi, I’m Jamie, and I look forward to helping you plan your perfect trip to Scotland…', '2026/04/jamie'],
                ['Harry', 'Hi, I’m Harry, your dedicated guide to planning an unforgettable adventure with Dream Trips Scotland…', '2026/09/harry'],
                ['Ashton', 'Hi, I’m Ashton, your dedicated guide to planning an unforgettable adventure with Dream Trips Scotland…', '2026/09/ashton'],
                ['Diarmuid', 'Hi, I’m Diarmuid, your dedicated guide to planning an unforgettable adventure with Dream Trips Scotland…', '2026/10/diarmuid'],
                ['Emma', 'Hi, I’m Emma, your dedicated guide to planning an unforgettable adventure with Dream Trips Scotland…', '2026/10/emma'],
            ],
        ];

        $details = require database_path('seeders/data/team-details.php');

        foreach ($pages as $page => $members) {
            foreach ($members as $order => [$name, $bio, $photo]) {
                TeamMember::withTrashed()->firstOrCreate(compact('page', 'name'), [
                    'bio' => $bio,
                    'details' => $page === 'travel-agents' && isset($details[$name]) ? implode("\n\n", $details[$name]) : null,
                    'media_id' => $this->image($photo, $name),
                    'sort_order' => $order + 1,
                ]);
            }
        }
    }

    /** Answered only from the Terms and Conditions; keep the two in step. */
    private function faqs(): void
    {
        $faqs = [
            'How do I book?' => 'You can book by phone (credit card) or through our payment portal. Using either method, or paying by bank transfer, confirms agreement to our Terms and Conditions for all travellers.',
            'How much is the deposit?' => 'The standard deposit is 30% of the total trip price. Some services, such as golf, event tickets, special accommodation and transport, may require full payment upfront. Those amounts are non-refundable and are flagged when you book.',
            'When is the balance due?' => 'The balance is due 100 days before departure, unless otherwise agreed with our agent.',
            'How can I pay, and are there card fees?' => 'You can pay by bank transfer or by credit card, through the online portal or by phone. A third-party payment processing fee of up to 5.5% applies to card transactions.',
            'Is my deposit refundable?' => 'Deposits are non-refundable unless your tour is cancelled by us. In some cases they may be transferable to another date or traveller.',
            'How do I cancel, and what does it cost?' => 'The lead passenger must cancel in writing (email is fine). If you booked through an agent, the agent must notify us. Cancellation takes effect when we confirm receipt. Charges depend on the notice given: 60 days or more, the 30% deposit; 30 to 59 days, 50% of the total trip cost; 15 to 29 days, 75%; 8 to 14 days, 90%; 0 to 7 days, 100%. Refunds are subject to a 10% handling fee, and supplier penalties may also apply.',
            'Can I transfer my booking to someone else?' => 'Yes, if you authorise it in writing, the new traveller accepts the Terms and Conditions and has valid travel insurance (insurance is not transferable), and all fees are paid.',
            'Do I need travel insurance?' => 'Yes. Travel insurance is mandatory for all travellers and must cover accidents, medical expenses, evacuation, cancellations and activities.',
            'Who can drive on a self-drive tour?' => 'The main driver needs a valid credit card in their name and a licence held for at least two years, and should be aged 25 to 75. Some vehicles require drivers to be 30 or over, and younger or older drivers may be accepted with surcharges. Contact us if you are outside this age range.',
            'What is included in a self-drive package?' => 'Accommodation, breakfasts, a rental car (with compulsory insurance, unlimited mileage and breakdown cover) and a personal itinerary.',
            'What is included in an escorted tour?' => 'A driver-guide, vehicle, accommodation, breakfasts, attraction entry, sightseeing, tolls and road fees, and dining advice. For safety, drivers are limited to eight hours of driving plus one hour for lunch each day.',
            'Can children travel?' => 'Travellers under 18 must be accompanied by an adult. Certain offers may have additional restrictions. Tell us if anyone in your party will be under 18 at the time of travel.',
            'What if you cancel or change my booking?' => 'We may cancel if minimum numbers are not met or payments are not made on time. If we cancel for other reasons, you may choose a refund or, if available, a replacement trip of equivalent standard and price. If we need to make changes, we will tell you as early as possible.',
            'How do I make a complaint?' => 'Raise it in writing with your sales agent as soon as possible. They can escalate it to management.',
        ];

        $order = 0;
        foreach ($faqs as $question => $answer) {
            Faq::withTrashed()->firstOrCreate(compact('question'), ['answer' => $answer, 'sort_order' => ++$order]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;

/** Home page wording and images. Corrections to the old wording are listed in docs/reference/COPY_CHANGES.md. */
class HomeSeeder extends Seeder
{
    public function run(MediaLibrary $media): void
    {
        $image = fn (string $source, string $alt, int $w = 1200, int $h = 800) => $media->fromSource($source, $alt, $w, $h)->id;

        $page = Page::firstOrCreate(['slug' => 'home'], [
            'title' => 'Home',
            'seo_title' => 'Tours in Scotland | Self-drive | Chauffeur driven | Coach tours',
            'meta_description' => 'Plan your Scotland vacation with self-drive, chauffeur driven and coach tours from Dream Trips Scotland. Request a free quote.',
        ]);

        $sections = [
            'hero' => [
                'badge' => "Scotland's Top-Rated Tour Experts",
                'heading' => 'Discover the Best Value',
                'highlight' => 'Scotland Vacation',
                'text' => 'Experience Scotland’s Highlands, castles, coastlines, and villages on expertly planned tours that deliver value. Enjoy comfortable travel, local insights, and curated itineraries designed to help you see more of Scotland for less.',
                'image' => $image('2026/05/small-group-3', 'Aerial view of a Scottish coastal town with castle ruins', 1920, 1080),
                'stats' => [
                    ['value' => '6200+', 'label' => 'Scotland Journeys'],
                    ['value' => '100%', 'label' => 'Tailor-Made'],
                    ['value' => '214', 'label' => 'Destinations'],
                ],
            ],
            'quiz' => [
                'heading' => 'Complete the Survey Below to Unlock Our Best Travel Packages',
                'rating' => '4.9/5 from 456+ verified Google reviews',
                'trust' => [
                    ['icon' => 'lock', 'text' => 'Your Data Stays Private'],
                    ['icon' => 'check-circle', 'text' => 'Free. No Obligation'],
                    ['icon' => 'headset', 'text' => 'Support All the Way'],
                ],
                'note' => 'No hidden fees · Quick response · 100% free quote',
            ],
            'features' => ['items' => [
                ['icon' => 'price', 'title' => 'Honest, Upfront Pricing', 'text' => 'Clearly outlined details for complete peace of mind'],
                ['icon' => 'feature-value', 'title' => 'More Scotland for Less', 'text' => 'Carefully crafted vacations designed for maximum value'],
                ['icon' => 'feature-safety', 'title' => 'Safety First', 'text' => 'Explore Scotland with complete peace of mind.'],
                ['icon' => 'feature-support', 'title' => 'Customer Support', 'text' => 'Dedicated personal support from start to finish.'],
            ]],
            'about' => [
                'eyebrow' => 'About DreamTrips Scotland',
                'heading' => 'Crafting Unforgettable Scotland Journeys',
                'quote' => '“Scotland leaves an impression that lasts well beyond your journey.”',
                'text' => 'At DreamTrips Scotland, we create expertly guided journeys designed to help you experience the country the way it’s meant to be seen: slowly, deeply, and meaningfully. With passionate local guides leading the way, you’ll go beyond the standard highlights and discover the true heart of Scotland — its stories, landscapes, and hidden gems.',
                'text_mobile' => 'At DreamTrips Scotland, we create expertly guided journeys that reveal Scotland’s stories, landscapes, and hidden gems through passionate local guides.',
                'points' => [
                    'Expert-led escorted tours with passionate local guides.',
                    'Stress-free travel with everything taken care of.',
                    'Authentic experiences beyond the usual tourist routes.',
                    'Local insight and stories you won’t find anywhere online.',
                ],
                'button' => 'Get Instant Quote',
                'image' => $image('2026/10/untitled-design-44-6a311a2eb0f38', 'Travellers on a DreamTrips Scotland tour', 616, 622),
                'stat_value' => '15+',
                'stat_label' => 'Years of Scotland Expertise',
            ],
            'journeys' => [
                'eyebrow' => 'Choose Your Journey',
                'heading' => 'The Perfect Way to Explore Scotland',
                'text' => 'Explore Scotland your way with self-drive freedom, guided coach tours, or luxury chauffeur-driven experiences. Each option is designed for comfort, discovery, and unforgettable memories across Scotland’s most iconic landscapes.',
                'button' => 'Get Quote',
            ],
            'packages' => [
                'eyebrow' => 'Signature Journeys',
                'heading' => 'Tour Packages For Every Traveller',
                'text' => 'Every journey is fully customizable. These are our most loved itineraries, perfected over years of delighting travellers.',
                'more' => 'View more packages',
            ],
            'why' => [
                'eyebrow' => 'Travel With Confidence',
                'heading' => 'Why We Are The Right Choice For You',
                'text' => 'Whether you take the wheel on a self-drive adventure, relax with a private chauffeur, or join a small group coach tour, expect a carefully crafted Scotland experience completely free of hidden costs and tourist traps.',
                'button' => 'Start Your Journey Now',
                'image' => $image('2026/05/gallery4-1', 'Edinburgh Castle lit up at dusk', 800, 800),
                'items' => [
                    ['icon' => 'why-highlights', 'title' => 'Beyond the highlights — hidden Scotland included', 'text' => 'The iconic landmarks, plus remote glens, secret distilleries, and coastal villages most tours never find.'],
                    ['icon' => 'why-flexible', 'title' => 'Flexible itineraries that adapt in real time', 'text' => 'Our guides adapt instantly — chasing light, avoiding crowds, making every moment count.'],
                    ['icon' => 'why-pricing', 'title' => '100% transparent, all-inclusive pricing', 'text' => 'One price. Accommodation, meals, entrance fees, and transfers included — no upsells, no surprises.'],
                    ['icon' => 'why-culture', 'title' => 'Genuine Scottish cultural immersion', 'text' => 'Ceilidh evenings, private distillery tastings, local moments — experiences no bus tour can replicate.'],
                ],
            ],
            'easy' => [
                'eyebrow' => 'Stress-Free Travel',
                'heading' => 'Discover Scotland the Stress-Free Way',
                'text' => 'We take care of every detail so you can simply show up, breathe in the Highland air, and let Scotland do the rest.',
                'items' => [
                    ['icon' => 'easy-detail', 'title' => 'Every Detail. Already Handled.', 'text' => 'Our Scottish experts plan every detail—hand-picked stays, ideal pacing, and insider stops—so nothing is left to chance.'],
                    ['icon' => 'easy-access', 'title' => 'Insider access. Real moments.', 'text' => 'Our local connections open doors beyond tourist routes—insights, expert tips, and Scotland’s true heart, hassle-free.'],
                    ['icon' => 'easy-travel', 'title' => 'Travel Your Way', 'text' => 'Take the wheel on a self-drive adventure, or relax with a private chauffeur or coach tour—every journey is seamless.'],
                ],
            ],
            'testimonials' => [
                'eyebrow' => 'Testimonials',
                'heading' => 'What Our Guests Say',
                'rating' => 'Excellent • 456+ Reviews on Google',
                'video_id' => 'VEgYa9z4-s4', // background video on larger screens
            ],
            'gallery' => [
                'eyebrow' => 'Gallery',
                'heading' => 'Discover the Best of Scotland',
                'text' => 'Scotland has a way of taking your breath away around every corner. These are just a few of the moments travelers have experienced — and yours could be next.',
                'items' => [
                    ['title' => 'Glencoe Valley', 'size' => 'wide', 'image' => $image('2026/06/glencoe-valley', 'Walkers in Glencoe Valley')],
                    ['title' => 'Edinburgh Castle', 'size' => 'narrow', 'image' => $image('2026/06/edinburgh-castle', 'Edinburgh Castle')],
                    ['title' => 'Castle Stalker', 'size' => 'narrow', 'image' => $image('2026/06/castle-stalker', 'Walkers near Castle Stalker')],
                    ['title' => 'Loch Lomond', 'size' => 'narrow', 'image' => $image('2026/06/loch-lomond', 'A tour group beside Loch Lomond')],
                    ['title' => 'Isle of Skye', 'size' => 'narrow', 'image' => $image('2026/06/isle-of-skye', 'A tour group on the Isle of Skye')],
                    ['title' => 'Neist Point Lighthouse', 'size' => 'wide', 'image' => $image('2026/05/scotland-tours-3', 'Neist Point Lighthouse on the Isle of Skye')],
                ],
            ],
            'payments' => [
                'eyebrow' => 'Find Your Style',
                'heading' => 'Simple Secure Payments No Worries Ever',
                'text' => 'Whether you’re traveling with friends, family, or colleagues — our flexible group payment options make booking your Scotland tour simple, straightforward, and completely hassle-free for everyone involved.',
                'button' => 'Get Your Exclusive Deal Now!',
                'items' => [
                    ['icon' => 'phone-device', 'title' => 'No More Payment Headaches', 'text' => 'Let each traveler pay securely online — no more chasing or managing group payments.'],
                    ['icon' => 'shield', 'title' => 'Secure & Convenient', 'text' => 'Fast, safe, and hassle-free transactions so you can book with complete confidence.'],
                    ['icon' => 'bookmark', 'title' => 'Instant Booking Confirmation', 'text' => 'Once your group is finalized, your booking is confirmed immediately — no back and forth needed.'],
                    ['icon' => 'cash', 'title' => 'Flexible Payment Options', 'text' => 'Multiple secure payment options available to suit every traveler in your whole group.'],
                ],
            ],
            'partners' => [
                'eyebrow' => 'Travel Partners',
                'heading' => 'Our Best Trusted Partners',
                'text' => 'Our journeys are supported by trusted partners who share our commitment to exceptional service, seamless travel, and unforgettable experiences.',
            ],
            'articles' => [
                'eyebrow' => 'Latest Articles',
                'heading' => 'Our Articles',
                'text' => 'A curated collection of insights, guides, and stories to inspire your next unforgettable Scotland experience.',
                'more' => 'Read More',
            ],
            'cta' => [
                'eyebrow' => 'Craft Your Trip',
                'heading' => 'Plan Your Scotland Tour',
                'text' => 'Let Scotland’s stories become yours. Our team of native experts is ready to craft something extraordinary — crafted entirely around you.',
                'trust' => [
                    ['icon' => 'lock', 'text' => 'Secure booking'],
                    ['icon' => 'check-circle', 'text' => 'Free quote'],
                    ['icon' => 'star-outline', 'text' => '5 star Rated'],
                ],
                'button' => 'Plan My Scotland Tour',
                'image' => $image('2026/06/scotland-3', '', 1920, 200),
            ],
        ];

        $order = 0;
        foreach ($sections as $key => $data) {
            $page->sections()->firstOrCreate(['key' => $key], ['data' => $data, 'sort_order' => ++$order]);
        }

        $this->testimonials($image);
        $this->partners($image);
        $this->articles($image);
    }

    private function testimonials(callable $image): void
    {
        $rows = [
            ['Sandra & William T.', 'Private Anniversary Journey · 7 Days', '2026/05/jen-san-fillippo', 'My husband surprised me with this trip for our 30th anniversary and I was speechless from start to finish. The attention to detail was unlike anything we have ever experienced — flowers in our room at every property, a private sunset cruise on Loch Lomond, and a guide who somehow knew exactly when to speak and when to simply let Scotland do the talking.'],
            ['Patricia H.', 'Solo Private Luxury Tour · 6 Days', '2026/05/cindy-rigoli', 'As someone who had always dreamed of Scotland but feared the logistics of travelling there alone, this was the perfect answer. I never once felt like a solo traveller — I felt like a guest. Every morning I woke up knowing exactly what extraordinary thing awaited me that day. That peace of mind alone was worth every penny.'],
            ['The Morrison Family', 'Family Luxury Tour · 9 Days', '2026/05/brendan-tolley', 'We brought three generations of our family to Scotland — grandparents, parents, and two teenage grandchildren — and somehow every single one of us was completely captivated. The guides made history come alive for the children while keeping the experience genuinely luxurious for the adults. A near impossible balance, pulled off perfectly.'],
        ];

        foreach ($rows as $order => [$name, $trip, $source, $quote]) {
            Testimonial::firstOrCreate(['context' => 'home', 'name' => $name], [
                'trip' => $trip,
                'quote' => $quote,
                'media_id' => $image($source, '', 80, 80),
                'sort_order' => $order + 1,
            ]);
        }
    }

    private function partners(callable $image): void
    {
        $rows = [
            'Go Iceland Tours' => '2026/03/logo',
            'Go Rail Travel' => '2026/06/grt-transparent-logo-white',
            'HenIt.ie' => '2026/03/go-irish-tours-logo-min-1-1-1-2-3-1',
            'Go Asian Tours' => '2026/03/layer_1-3',
            'Go Italia Trips' => '2026/06/go-italia-transparent-white',
            'Go Euro Golf' => '2026/03/gold-logo-1-2',
            'StagIt.ie' => '2026/03/go-irish-tours-logo-min-1-1-1-2-2-1',
            'Go Scottish Tours' => '2026/03/logo-white-webp',
        ];

        $order = 0;
        foreach ($rows as $name => $source) {
            Partner::firstOrCreate(['name' => $name], [
                'media_id' => $image($source, $name, 240, 70),
                'sort_order' => ++$order,
            ]);
        }
    }

    private function articles(callable $image): void
    {
        $rows = [
            'top-10-must-see-destinations-in-scotland' => ['Top 10 Must-See Destinations in Scotland', '2025/05/isle-of-skye-1'],
            'a-complete-guide-to-scottish-cuisine' => ['A Complete Guide to Scottish Cuisine: What to Eat on Your Tour', '2024/10/untitled-design-1-1'],
            'the-best-castles-in-scotland' => ['The Best Castles in Scotland: A Guide to Scotland’s Majestic Fortresses', '2025/05/eilean-donan-castle-2'],
        ];

        foreach ($rows as $slug => [$title, $source]) {
            Article::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'body' => '[CONFIRM: article text. The old site had no Scotland text under this title.]',
                'media_id' => $image($source, $title),
                'published_on' => '2024-10-22',
            ]);
        }
    }
}

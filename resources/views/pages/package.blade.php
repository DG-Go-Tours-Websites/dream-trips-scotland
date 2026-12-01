{{-- One tour package. Wording shared by all packages comes from the "package-template" page. --}}
@php
    $hero = $package->heroImage?->url() ? $package->heroImage : $package->cardImage;
    $saving = $package->regular_price && $package->price && $package->regular_price > $package->price ? $package->regular_price - $package->price : null;
    $urgency = $package->urgencyText();
    // The price box is always shown, even if the shared wording has been removed.
    $offer = ($wording['offer'] ?? []) + ['heading' => 'Package Includes', 'badge' => 'Special Offer', 'expect_heading' => 'What to expect', 'expect' => [], 'button' => 'Check Availability'];
    $details = $wording['details'] ?? [];
    $rating = $wording['rating'] ?? null;
    $enquire = $wording['enquire'] ?? ['heading' => 'Enquire Now!', 'text' => '', 'ask' => 'Ask Us A Question'];
    $card = 'rounded-[20px] bg-white p-5 lg:p-12';
    $title = $package->seo_title ?: $package->title.' | '.site('brand_name');
    // Several recovered descriptions open the same way, so the title keeps each one distinct.
    $description = $package->meta_description ?: \Illuminate\Support\Str::limit($package->title.': '.$package->summary, 157);
@endphp
<x-layouts.app :title="$title" :description="$description" :image="$package->socialImage ?? $hero" :noindex="$package->noindex"
               :breadcrumbs="['Tour Packages' => route('packages.index'), $package->title => route('packages.show', $package)]">
    <x-package-schema :package="$package" :image="$hero" :description="$description" />
    @if ($hero?->url())
        <x-slot:head>
            <link rel="preload" as="image" href="{{ $hero->url(800) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
        </x-slot:head>
    @endif

    <div class="bg-deep pb-3">
        <section class="relative isolate overflow-hidden px-4 pb-20 pt-10 text-center text-white">
            <x-media :media="$hero" alt="" eager sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
            <div class="absolute inset-0 -z-10 bg-deep/65"></div>
            <h1 class="mx-auto max-w-[960px] font-ui text-[28px] font-bold leading-[1.2] lg:text-[44px]">{{ $package->title }}</h1>
            @if ($package->destination || $package->days)
                <p class="mt-4 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 font-ui text-base">
                    <x-icon name="map-pin" class="size-5" />
                    @if ($package->destination)<span>{{ $package->destination->name }}</span>@endif
                    @if ($package->days)<span>{{ $package->days }} days{{ $package->nights ? ' / '.$package->nights.' nights' : '' }}</span>@endif
                </p>
            @endif
            @if ($rating)
                <div class="mx-auto mt-6 w-fit rounded-xl bg-white px-10 py-3 font-ui text-ink">
                    <p class="flex items-center gap-3 text-3xl font-bold text-rating">{{ $rating['score'] }}
                        <span class="flex" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="size-6" />@endfor</span>
                    </p>
                    <p class="text-xl">{{ $rating['source'] }}</p>
                    <p class="text-base text-muted">{{ $rating['label'] }}</p>
                </div>
            @endif
        </section>

        <div class="relative mx-auto -mt-10 max-w-[1200px] space-y-5 px-2.5">
            <section class="{{ $card }}" aria-labelledby="includes-heading">
                <h2 id="includes-heading" class="text-center font-ui text-[26px] font-bold lg:text-4xl">{{ $offer['heading'] }}</h2>
                <div class="relative mt-10 border-2 border-brand bg-wash p-5 lg:p-8">
                    @if ($saving)
                        <p class="absolute -right-2 -top-8 flex size-[92px] flex-col items-center justify-center rounded-full bg-rating font-ui text-xl font-bold leading-6 text-white lg:-right-6">
                            <span>${{ number_format($saving) }}</span><span>Off</span>
                        </p>
                    @endif
                    <p class="text-center font-ui text-lg font-bold uppercase text-brand">{{ $offer['badge'] }}</p>
                    <div class="mt-8 grid items-center gap-8 md:grid-cols-2">
                        <div class="mx-auto font-ui">
                            <h3 class="font-ui text-xl font-bold">{{ $offer['expect_heading'] }}</h3>
                            <ul class="mt-4 space-y-3">
                                @foreach ($offer['expect'] as $item)
                                    <li class="flex items-center gap-3"><x-icon :name="$item['icon']" class="size-5 text-brand" /> {{ $item['text'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="text-center font-ui">
                            @if ($package->price)
                                @if ($saving)
                                    <p class="text-lg"><span class="sr-only">Was </span><s>${{ $package->regular_price }}</s></p>
                                @endif
                                <p class="text-3xl font-bold leading-9">From<br>${{ $package->price }}</p>
                                @if ($urgency)
                                    <p class="mt-2 flex items-center justify-center gap-1.5 text-sm text-urgent"><x-icon name="clock" class="size-3.5" /> {{ $urgency }}</p>
                                @endif
                            @endif
                            <p class="mt-5"><x-button href="#enquire">{{ $offer['button'] }}</x-button></p>
                        </div>
                    </div>
                </div>
                @if ($package->perks)
                    <ul class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2 font-ui text-sm font-medium">
                        @foreach ($package->perks as $perk)
                            <li class="flex items-center gap-1.5"><x-icon name="check" class="size-3.5 stroke-[3] text-brand" /> {{ $perk }}</li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="{{ $card }}" aria-labelledby="itinerary-heading">
                <h2 id="itinerary-heading" class="text-center font-ui text-[26px] font-bold lg:text-4xl">{{ $details['itinerary'] ?? 'Detailed Itinerary' }}</h2>
                @if ($package->description)
                    <div class="prose-site mt-6">
                        @foreach (preg_split('/\R{2,}/', $package->description) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif
                @if ($hero?->url())
                    <x-media :media="$hero" :alt="$package->title" sizes="(min-width: 1200px) 1100px, 100vw" class="mt-6 max-h-[620px] w-full rounded-[20px] object-cover" />
                @endif

                @if ($package->price)
                    <p class="mt-6 flex flex-wrap items-center justify-between gap-3 border-b border-[#b9b9b9] pb-5 font-ui text-lg font-bold">
                        <span class="flex items-center gap-3"><x-icon name="map-pin" class="size-8 text-cta" /> {{ $package->title }}</span>
                        <span class="text-center"><span class="block text-brand">From</span>${{ $package->price }}</span>
                    </p>
                @endif

                <div class="mt-6 space-y-px">
                    @foreach ($package->itineraryDays as $day)
                        <x-disclosure :title="$day->title" :open="$loop->first">
                            <p class="whitespace-pre-line">{{ $day->body }}</p>
                            @php $photos = collect($day->media_ids)->map(fn ($id) => $dayImages[$id] ?? null)->filter(); @endphp
                            @if ($photos->isNotEmpty())
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($photos as $photo)
                                        <x-media :media="$photo" sizes="(min-width: 640px) 540px, 100vw" class="h-[240px] w-full object-cover" />
                                    @endforeach
                                </div>
                            @endif
                        </x-disclosure>
                    @endforeach
                </div>
            </section>

            <div class="{{ $card }} space-y-2">
                @foreach (['highlights' => $package->highlights, 'overnights' => $package->overnights, 'inclusions' => $package->inclusions, 'exclusions' => $package->exclusions] as $key => $items)
                    @if ($items)
                        <x-disclosure :title="$details[$key] ?? \Illuminate\Support\Str::headline($key)" :open="$loop->first">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </x-disclosure>
                    @endif
                @endforeach
                @if ($package->mapImage)
                    <x-disclosure :title="$details['map'] ?? 'Map'">
                        <x-media :media="$package->mapImage" :alt="$package->title.' route map'" sizes="(min-width: 768px) 724px, 100vw" class="mx-auto h-auto w-full max-w-[724px]" />
                    </x-disclosure>
                @endif
                @if ($package->faqs->isNotEmpty())
                    <x-disclosure :title="$details['faqs'] ?? 'Questions'">
                        @foreach ($package->faqs as $faq)
                            <h3 class="font-ui text-base font-bold">{{ $faq->question }}</h3>
                            <p>{{ $faq->answer }}</p>
                        @endforeach
                    </x-disclosure>
                @endif
            </div>

            @if ($package->images->isNotEmpty())
                <section class="{{ $card }}" aria-label="Photos">
                    <ul class="grid gap-3 sm:grid-cols-3">
                        @foreach ($package->images as $image)
                            <li><x-media :media="$image->media" sizes="(min-width: 640px) 33vw, 100vw" class="h-[220px] w-full object-cover" /></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section id="enquire" class="{{ $card }} scroll-mt-24" aria-labelledby="enquire-heading">
                <h2 id="enquire-heading" class="text-center font-ui text-[26px] font-bold lg:text-4xl">{{ $enquire['heading'] }}</h2>
                <p class="mt-3 text-center text-lg text-muted">{{ $enquire['text'] }}</p>
                <x-form-card class="mx-auto mt-6 max-w-2xl">
                    <x-enquiry-form uid="package" form="Package page" :package="$package" extended />
                </x-form-card>
                <p class="mt-5 text-center">
                    <x-enquiry-link form="Ask Us A Question" :package="$package" class="inline-flex min-h-11 items-center gap-2 font-medium text-cta-dark hover:underline">
                        {{ $enquire['ask'] }} <x-icon name="arrow-right" class="size-4" />
                    </x-enquiry-link>
                </p>
                @if ($package->tourType)
                    <p class="text-center"><a href="/{{ $package->tourType->slug }}" class="inline-flex min-h-11 items-center text-brand-dark underline">More {{ $package->tourType->name }} packages</a></p>
                @endif
            </section>
        </div>
    </div>

    @if ($reviews)
        @include('sections.customer-reviews', ['content' => $reviews['content']] + $reviews['data'])
    @endif
</x-layouts.app>

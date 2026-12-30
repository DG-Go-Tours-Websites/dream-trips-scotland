{{-- One tour package. Wording shared by all packages comes from the "package-template" page. --}}
{{--
    Layout: a photo header; then, on desktop, the content on the left and a sticky price card on the right.
    On phones the price card comes first (floating over the header), then the content, then the enquiry form.
--}}
@php
    $hero = $package->heroImage?->url() ? $package->heroImage : $package->cardImage;
    $saving = $package->regular_price && $package->price && $package->regular_price > $package->price ? $package->regular_price - $package->price : null;
    $urgency = $package->urgencyText();
    // The price box is always shown, even if the shared wording has been removed.
    $offer = ($wording['offer'] ?? []) + ['heading' => 'Package Includes', 'badge' => 'Special Offer', 'expect_heading' => 'What to expect', 'expect' => [], 'button' => 'Check Availability'];
    $details = $wording['details'] ?? [];
    $rating = $wording['rating'] ?? null;
    $enquire = $wording['enquire'] ?? ['heading' => 'Enquire Now!', 'text' => '', 'ask' => 'Ask Us A Question'];
    $alsoLike = ($wording['related'] ?? []) + ['heading' => 'You Might Also Like', 'text' => ''];
    $card = 'rounded-2xl bg-white p-4 shadow-sm sm:p-7 lg:p-8';
    $heading = 'font-display text-2xl font-bold leading-tight text-heading lg:text-[32px]';
    $title = $package->seo_title ?: $package->title.' | '.site('brand_name');
    // Several recovered descriptions open the same way, so the title keeps each one distinct.
    $description = $package->meta_description ?: \Illuminate\Support\Str::limit($package->title.': '.$package->summary, 157);
    $detailLists = array_filter(['highlights' => $package->highlights, 'overnights' => $package->overnights, 'inclusions' => $package->inclusions, 'exclusions' => $package->exclusions]);
    $hasDetails = $detailLists || $package->mapImage || $package->faqs->isNotEmpty();
@endphp
<x-layouts.app :title="$title" :description="$description" :image="$package->socialImage ?? $hero" :noindex="$package->noindex" overlay
               :breadcrumbs="['Tour Packages' => route('packages.index'), $package->title => route('packages.show', $package)]">
    <x-package-schema :package="$package" :image="$hero" :description="$description" />
    @if ($hero?->url())
        <x-slot:head>
            <link rel="preload" as="image" href="{{ $hero->url(800) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
        </x-slot:head>
    @endif

    {{-- Header --}}
    <section class="relative isolate flex min-h-[420px] flex-col items-center justify-center overflow-hidden bg-deep px-4 pb-24 pt-[110px] text-center text-white sm:min-h-[480px] lg:min-h-[480px] lg:pb-32 lg:pt-[130px]">
        <x-media :media="$hero" :alt="($hero?->alt && ! str_contains(mb_strtolower($hero->alt), mb_strtolower($package->title)) ? $hero->alt.': ' : '').$package->title" eager sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
        <div class="absolute inset-0 -z-10 bg-deep/70"></div>
        <h1 class="mx-auto max-w-[900px] font-display text-[26px] font-bold leading-[1.2] sm:text-[32px] lg:text-[44px]">{{ $package->title }}</h1>
        @if ($package->destination || $package->days)
            <p class="mt-4 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 font-ui text-base">
                @if ($package->destination)
                    <span class="inline-flex items-center gap-1.5"><x-icon name="map-pin" class="size-4" /> {{ $package->destination->name }}</span>
                @endif
                @if ($package->days)
                    <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ $package->days }} days{{ $package->nights ? ' / '.$package->nights.' nights' : '' }}</span>
                @endif
            </p>
        @endif
        @if ($rating)
            <p class="mt-5 inline-flex flex-wrap items-center justify-center gap-x-2 gap-y-1 rounded-full bg-white px-5 py-2 font-ui text-ink shadow">
                <span class="text-xl font-bold text-rating">{{ $rating['score'] }}</span>
                <span class="flex text-rating" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="size-4" />@endfor</span>
                <span class="text-sm font-semibold">{{ $rating['source'] }}</span>
                <span class="text-sm text-muted">{{ $rating['label'] }}</span>
            </p>
        @endif
    </section>

    <div class="bg-wash pb-14 lg:pb-20">
        <div class="relative mx-auto -mt-16 max-w-[1180px] px-3 sm:px-4 lg:-mt-20 lg:px-6">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start lg:gap-8">

                {{-- Price and booking: first on phones, a sticky column on desktop --}}
                <aside class="lg:order-2 lg:sticky lg:top-24" aria-label="Price and booking">
                    <div class="rounded-2xl border-t-4 border-brand bg-white p-5 text-center shadow-lg sm:p-6 lg:p-7">
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <p class="font-ui text-sm font-bold uppercase tracking-wide text-brand">{{ $offer['badge'] }}</p>
                            @if ($saving)
                                <p class="rounded-full bg-rating px-3 py-0.5 font-ui text-sm font-bold text-white">${{ number_format($saving) }} off</p>
                            @endif
                        </div>
                        @if ($package->price)
                            <p class="mt-4 font-ui text-sm font-semibold uppercase tracking-wide text-muted">From</p>
                            <p class="flex items-baseline justify-center gap-3 font-ui">
                                <span class="text-[44px] font-bold leading-none text-ink">${{ $package->price }}</span>
                                @if ($saving)
                                    <s class="text-lg text-muted"><span class="sr-only">Was </span>${{ $package->regular_price }}</s>
                                @endif
                            </p>
                            @if ($urgency)
                                <p class="mt-3 flex items-center justify-center gap-1.5 font-ui text-sm text-urgent"><x-icon name="clock" class="size-3.5" /> {{ $urgency }}</p>
                            @endif
                        @endif
                        <p class="mt-5"><x-button href="#enquire" class="w-full">{{ $offer['button'] }}</x-button></p>
                        @if ($package->perks)
                            <ul class="mt-5 space-y-2 border-t border-[#e1e6eb] pt-5 text-left font-ui text-sm font-medium">
                                @foreach ($package->perks as $perk)
                                    <li class="flex items-center gap-2"><x-icon name="check" class="size-4 shrink-0 stroke-[3] text-brand" /> {{ $perk }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <p class="mt-4">
                            <x-enquiry-link form="Ask Us A Question" :package="$package" class="inline-flex min-h-11 items-center gap-2 font-ui text-sm font-medium text-cta-dark hover:underline">
                                {{ $enquire['ask'] }} <x-icon name="arrow-right" class="size-4" />
                            </x-enquiry-link>
                        </p>
                    </div>
                </aside>

                {{-- The package itself --}}
                <div class="min-w-0 space-y-6 lg:order-1">
                    @if ($offer['expect'])
                        <section class="{{ $card }}" aria-labelledby="includes-heading">
                            <h2 id="includes-heading" class="{{ $heading }}">{{ $offer['heading'] }}</h2>
                            <h3 class="mt-4 font-display text-base font-semibold text-muted">{{ $offer['expect_heading'] }}</h3>
                            <ul class="mt-3 grid gap-3 font-ui sm:grid-cols-2">
                                @foreach ($offer['expect'] as $item)
                                    <li class="flex items-center gap-3 rounded-lg bg-wash px-4 py-3"><x-icon :name="$item['icon']" class="size-5 shrink-0 text-brand" /> <span>{{ $item['text'] }}</span></li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <section class="{{ $card }}" aria-labelledby="itinerary-heading">
                        <h2 id="itinerary-heading" class="{{ $heading }}">{{ $details['itinerary'] ?? 'Detailed Itinerary' }}</h2>
                        @if ($package->description)
                            <div class="prose-site mt-4 max-w-[75ch]">
                                @foreach (preg_split('/\R{2,}/', $package->description) as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        @endif
                        @if ($package->itineraryDays->isNotEmpty())
                            <div class="mt-6 space-y-2">
                                @foreach ($package->itineraryDays as $day)
                                    <x-disclosure :title="$day->title" :open="$loop->first">
                                        <p class="whitespace-pre-line">{{ $day->body }}</p>
                                        @php $photos = collect($day->media_ids)->map(fn ($id) => $dayImages[$id] ?? null)->filter(); @endphp
                                        @if ($photos->isNotEmpty())
                                            <div class="grid gap-3 sm:grid-cols-2">
                                                @foreach ($photos as $photo)
                                                    @php
                                                        $place = trim((string) $photo->alt);
                                                        $photoAlt = $place === '' || str_contains(mb_strtolower($day->title), mb_strtolower($place))
                                                            ? $day->title.', '.$package->title
                                                            : $place.', '.$day->title;
                                                    @endphp
                                                    <x-media :media="$photo" :alt="$photoAlt" sizes="(min-width: 640px) 380px, 100vw" class="h-[200px] w-full rounded-lg object-cover sm:h-[220px]" />
                                                @endforeach
                                            </div>
                                        @endif
                                    </x-disclosure>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    @if ($hasDetails)
                        <section class="{{ $card }} space-y-2" aria-label="Package details">
                            @foreach ($detailLists as $key => $items)
                                <x-disclosure :title="$details[$key] ?? \Illuminate\Support\Str::headline($key)" :open="$loop->first">
                                    <ul class="list-disc space-y-1 pl-5">
                                        @foreach ($items as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </x-disclosure>
                            @endforeach
                            @if ($package->mapImage)
                                <x-disclosure :title="$details['map'] ?? 'Map'">
                                    <x-media :media="$package->mapImage" :alt="$package->title.' route map'" sizes="(min-width: 1024px) 700px, 100vw" class="mx-auto h-auto w-full max-w-[724px]" />
                                </x-disclosure>
                            @endif
                            @if ($package->faqs->isNotEmpty())
                                <x-disclosure :title="$details['faqs'] ?? 'Questions'">
                                    @foreach ($package->faqs as $faq)
                                        <h3 class="font-display text-base font-bold">{{ $faq->question }}</h3>
                                        <p>{{ $faq->answer }}</p>
                                    @endforeach
                                </x-disclosure>
                            @endif
                        </section>
                    @endif

                    @php $photos = $package->images->filter->media; @endphp
                    {{-- An image in the Trash is left out. --}}
                    @if ($photos->isNotEmpty())
                        <section class="{{ $card }}" aria-label="Photos">
                            <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($photos as $image)
                                    <li><x-media :media="$image->media" sizes="(min-width: 1024px) 220px, 50vw" class="h-[140px] w-full rounded-lg object-cover sm:h-[180px]" /></li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                </div>
            </div>

            {{-- Enquiry --}}
            <section id="enquire" class="mt-8 scroll-mt-24 rounded-2xl bg-white p-3 shadow-sm sm:p-7 lg:mt-10 lg:p-8" aria-labelledby="enquire-heading">
                <h2 id="enquire-heading" class="text-center font-display text-2xl font-bold leading-tight text-heading lg:text-[32px]">{{ $enquire['heading'] }}</h2>
                @if ($enquire['text'])
                    <p class="mt-3 text-center text-lg text-muted">{{ $enquire['text'] }}</p>
                @endif
                <x-form-card class="mx-auto mt-6 max-w-2xl">
                    <x-enquiry-form uid="package" form="Package page" :package="$package" extended />
                </x-form-card>
                @if ($package->tourType)
                    <p class="mt-5 text-center"><a href="/{{ $package->tourType->slug }}" class="inline-flex min-h-11 items-center text-brand-dark underline">More {{ $package->tourType->name }} packages</a></p>
                @endif
            </section>
        </div>

        {{-- Other packages of the same category --}}
        @if ($related->isNotEmpty())
            <section class="mx-auto mt-10 max-w-site px-3 sm:px-4 lg:mt-14 lg:px-2.5" aria-labelledby="related-heading">
                <h2 id="related-heading" class="text-center font-display text-2xl font-bold leading-tight text-heading lg:text-[32px]">{{ $alsoLike['heading'] }}</h2>
                @if ($alsoLike['text'])
                    <p class="mt-3 text-center text-lg text-muted">{{ $alsoLike['text'] }}</p>
                @endif
                <x-carousel class="mt-8" :label="$alsoLike['heading']" track="gap-5 pb-6">
                    @foreach ($related as $other)
                        <li class="w-[calc(100%-45px)] sm:w-[calc((100%-20px)/2)] lg:w-[calc((100%-40px)/3)]">
                            <x-package-card :package="$other" heading="h3" />
                        </li>
                    @endforeach
                </x-carousel>
                @if ($package->tourType)
                    <p class="mt-2 text-center"><a href="/{{ $package->tourType->slug }}" class="inline-flex min-h-11 items-center gap-2 font-medium text-brand-dark underline">View all {{ $package->tourType->name }} packages</a></p>
                @endif
            </section>
        @endif
    </div>

    @if ($reviews)
        @include('sections.customer-reviews', ['content' => $reviews['content']] + $reviews['data'])
    @endif
</x-layouts.app>

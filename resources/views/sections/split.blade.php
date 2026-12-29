{{-- Photo beside a heading, quote, paragraphs, tick list and button. "image_side" is left or right. --}}
@php
    // "fit" => "sgt": the 635 x 578 photo and 625 wide text column of the old Small Group Tours page.
    $sgt = in_array($content['fit'] ?? null, ['sgt', 'esc'], true);
    $esc = ($content['fit'] ?? null) === 'esc';
    // "collage" (Luxury Tours): a second, smaller photo ("second.image") overlaps the lower right corner of the first.
    $collage = ! empty($content['collage']);
    // 'short' (Private Tours): the same collage 49px less tall.
    $short = ($content['collage'] ?? null) === 'short';
    // "wide" (Honeymoon): a 635 x 526 photo and the 625 wide text column 65px from the page edges (1310 wide), 100px above and below.
    $wide = ! empty($content['wide']);
    $right = ($content['image_side'] ?? 'left') === 'right';
    $id = \Illuminate\Support\Str::slug($content['heading']);
@endphp
<section @class(['py-14 lg:py-[90px]', 'lg:!py-[100px]' => $wide, 'max-md:hidden' => ! empty($content['hide_on_mobile']), 'lg:min-h-[var(--sec-h,778px)]' => $sgt && ! $collage, 'lg:!min-h-[695px] lg:!pb-[88px] lg:!pt-[100px]' => $collage && ! $short, 'lg:!min-h-[646px] lg:!pb-[88px] lg:!pt-[100px]' => $short, 'bg-pale' => ($content['tone'] ?? 'wash') === 'wash', 'bg-white' => ($content['tone'] ?? 'wash') === 'white']) @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="{{ $id }}">
    <div @class(['grid gap-10', 'container-site lg:grid-cols-2 lg:gap-[50px]' => ! $sgt, 'mx-auto max-w-[1330px] px-[25px] md:px-5 md:grid-cols-2 md:items-center md:gap-5 lg:grid-cols-[635px_625px] lg:justify-between lg:gap-[50px] lg:px-[65px]' => $sgt, 'lg:!grid-cols-[635px_619px] lg:!px-2.5 max-md:!px-[15px] max-md:!gap-[52px] md:!grid-cols-[386fr_364fr] md:!gap-[50px] md:!px-2.5 md:!items-stretch' => $esc, 'lg:!max-w-none lg:!grid-cols-[42.2fr_50.8fr] lg:!gap-x-[5.5%] lg:!px-2.5 lg:!justify-normal lg:items-center' => $collage, 'lg:!max-w-[1310px] lg:!px-0 lg:!items-start' => $wide])>
        {{-- On wide screens the photo fills the height of the text, and is never shorter than 505px. --}}
        <div @class(['relative min-h-[260px] sm:min-h-[420px]', 'lg:min-h-[505px]' => ! $sgt, 'lg:min-h-[578px] max-md:!min-h-0 max-md:h-[200px]' => $sgt, 'md:!min-h-0 lg:!h-[590px] lg:!w-[641px] lg:max-w-none lg:self-start lg:mt-[9px] lg:-mb-[21px]' => $esc, 'lg:order-2' => $right, 'lg:!h-[507px] lg:!min-h-0 lg:!w-auto lg:!mt-0 lg:!mb-0' => $collage && ! $short, 'lg:!h-[458px] lg:!min-h-0 lg:!w-auto lg:!mt-0 lg:!mb-0' => $short, 'lg:!h-[526px] lg:!min-h-0' => $wide])>
            @if ($collage)
                <div class="absolute inset-x-0 top-0 h-full overflow-hidden {{ $short ? 'lg:h-[416px]' : 'lg:h-[465px]' }}">
                    <x-media :media="$images[$content['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 608px, 100vw" class="size-full object-cover object-right" />
                </div>
                <div class="absolute bottom-[-24px] right-[-12px] hidden h-[120px] w-[46%] overflow-hidden border-[5px] border-white sm:block md:h-[150px] lg:bottom-auto lg:left-[42.1%] lg:right-auto {{ $short ? 'lg:top-[258px]' : 'lg:top-[307px]' }} lg:h-[200px] lg:w-[61.8%]">
                    <x-media :media="$images[$content['second']['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 376px, 50vw" class="size-full object-cover" />
                </div>
            @else
            <x-media :media="$images[$content['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 660px, 100vw" class="absolute inset-0 h-full w-full object-cover {{ $esc ? 'object-left-top lg:object-[-380px_0px]' : '' }}" />
            @endif
            @if (! empty($content['badge']))
                {{-- A figure over the photo that counts up when it scrolls into view (it already reads in full without JavaScript). --}}
                <p class="absolute bottom-[15px] left-[15px] w-[230px] border border-white/20 bg-white/15 px-4 py-5 text-center text-white backdrop-blur-[6px] md:bottom-5 md:left-5"
                   x-data="{ n: {{ (int) $content['badge']['value'] }} }"
                   x-init="if (! matchMedia('(prefers-reduced-motion: reduce)').matches) { const io = new IntersectionObserver(([e]) => { if (! e.isIntersecting) return; io.disconnect(); const to = {{ (int) $content['badge']['value'] }}, t0 = performance.now(); const step = (t) => { const k = Math.min(1, (t - t0) / 1500); n = Math.round(to * k); if (k < 1) requestAnimationFrame(step); }; n = 0; requestAnimationFrame(step); }); io.observe($el); }">
                    <span class="block font-ui text-[56px] font-semibold leading-[56px]"><span x-text="n">{{ $content['badge']['value'] }}</span>+</span>
                    <span class="mt-1 block font-tight text-base leading-5">{{ $content['badge']['label'] }}</span>
                </p>
            @endif
        </div>
        <div @class(['self-center', 'max-md:text-center' => $sgt, 'lg:!self-start lg:pt-1' => $wide])>
            @if (! empty($content['eyebrow']))
                <p @class(['!mb-[27px]' => $collage, 'eyebrow-rule mb-6 inline-block text-xs font-medium uppercase tracking-[1.2px] text-[#2a2a2a]', 'leading-[22px]' => ! $sgt, 'leading-3' => $sgt, 'lg:!leading-[22px] lg:!mb-[17px]' => $wide])>{{ $content['eyebrow'] }}</p>
            @endif
            <h2 id="{{ $id }}" @class(['font-bold text-heading', 'text-[33px] leading-[1.1] tracking-[1.65px] lg:text-[44px] lg:tracking-[2.2px]' => ! $sgt, 'text-[36px] leading-[39.6px] tracking-[1.8px] md:text-[45px] md:leading-[49.5px] md:tracking-[2.25px]' => $sgt])>{{ $content['heading'] }}</h2>
            @if (! empty($content['quote']))
                <p @class(['mt-5 text-brand', 'text-lg leading-[27px]' => ! $sgt, 'text-base font-medium leading-[16.8px] tracking-[-0.16px] md:text-lg md:font-normal md:leading-[27px] md:tracking-normal' => $sgt, 'max-md:!leading-[27.2px]' => $esc, 'lg:!mt-[25px] lg:!leading-[19px]' => $wide])>{{ $content['quote'] }}</p>
            @endif
            @foreach ($content['paragraphs'] ?? [] as $paragraph)
                <p @class(['mt-4 text-lg', 'leading-[27px]' => ! $sgt, 'leading-[30.6px]' => $sgt, '!mt-[25px]' => $collage && $loop->first, '!mt-[13.5px]' => $collage && ! $loop->first, 'lg:!mt-[25px] lg:!leading-[27px]' => $wide])>{{ $paragraph }}</p>
            @endforeach
            @if (! empty($content['bullets']))
                <ul @class(['mt-6 space-y-3', 'max-md:px-[15px] max-md:text-left' => $sgt, 'lg:!mt-[39px] lg:!space-y-[7px]' => $wide])>
                    @foreach ($content['bullets'] as $bullet)
                        <li @class(['flex items-start gap-3', 'text-lg leading-[27px]' => ! $sgt, 'text-sm leading-[21px] md:text-lg md:leading-[27px]' => $sgt, 'lg:pb-[7px] lg:!gap-1' => $wide])><x-icon name="check" class="mt-1.5 size-4 stroke-[3] text-brand" /> {{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
            @if (! empty($content['button']))
                <p @class(['mt-8', 'max-md:text-center' => $sgt, '!mt-10' => $collage, 'lg:!mt-[18px]' => $wide])>
                    <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center justify-center bg-cta px-[30px] py-2 text-center text-lg font-medium leading-[18px] text-white hover:bg-cta-hover {{ $wide ? 'lg:!min-h-[49px] lg:!px-10' : '' }}">{{ $content['button'] }}</x-enquiry-link>
                </p>
            @endif
        </div>
    </div>
</section>

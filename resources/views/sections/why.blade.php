{{-- "variant" => "row" (Luxury Tours): text and a button beside one tall photo, with four short promises in a row (gold icon, title, one line) below. --}}
@if (($content['variant'] ?? null) === 'row')
<section class="relative isolate overflow-hidden bg-[linear-gradient(135deg,#00243f_0%,#002f55_55%,#06497a_100%)] pb-14 pt-14 text-white lg:min-h-[var(--sec-h,984px)] lg:pb-0 lg:pt-[100px]" @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="why-heading">
    <div class="mx-auto max-w-[1440px] px-[25px] lg:px-2.5">
        <div class="grid gap-8 lg:grid-cols-[727px_653px] lg:justify-between">
            <div class="max-lg:text-center">
                <x-section-heading id="why-heading" align="left" light size="b" :eyebrow="$content['eyebrow']" :heading="$content['heading']" class="max-w-[727px]" />
                @foreach ($content['paragraphs'] ?? [$content['text'] ?? ''] as $paragraph)
                    <p @class(['mt-5 font-sans text-[17px] leading-[22.5px] max-lg:mx-auto max-lg:max-w-[620px]', 'max-md:hidden' => ! empty($content['hide_text_on_mobile'])])>{{ $paragraph }}</p>
                @endforeach
                <p class="mt-8">
                    <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[41px] items-center bg-cta px-6 text-lg font-medium leading-[18px] text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
                </p>
            </div>
            <div class="relative h-[260px] sm:h-[420px] lg:h-[var(--photo-h,590px)]" @if (! empty($content['photo_h'])) style="--photo-h: {{ (int) $content['photo_h'] }}px" @endif>
                <x-media :media="$images[$content['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 653px, 100vw" class="absolute inset-0 size-full object-cover" />
            </div>
        </div>
        {{-- "phone_carousel": below 768px the four promises are a swipeable row (the next one peeks in from the right) and the item marked "phone_first" leads; from 768px it is the same grid as before. --}}
        @php $swipe = ! empty($content['phone_carousel']); @endphp
        @if ($swipe)
        <x-carousel light :dots="false" label="Why choose us" class="mt-10 max-md:-mr-[25px] lg:mt-[72px] lg:pb-[120px]" track="gap-4 md:grid md:grid-cols-2 md:gap-y-8 md:overflow-visible lg:grid-cols-4 lg:gap-y-0">
            @foreach ($content['items'] as $item)
                <li @class(['flex items-center gap-[15px] max-md:w-[85%] max-md:border max-md:border-white/20 max-md:bg-white/5 max-md:p-5 md:px-[30px] lg:border-white/30', 'max-md:order-first' => ! empty($item['phone_first']), 'lg:pl-[13px]' => $loop->first, 'lg:border-l' => ! $loop->first])>
                    <span class="flex size-[38px] shrink-0 items-center justify-center text-[#c8a97e]"><x-icon :name="$item['icon']" class="size-[38px] stroke-[1.2]" /></span>
                    <div>
                        <h3 class="font-display text-xl font-semibold leading-6 tracking-[1px]">{{ $item['title'] }}</h3>
                        <p class="mt-1 max-w-[278px] font-sans text-sm leading-[16.8px]">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </x-carousel>
        @else
        <ul class="mt-10 grid gap-y-8 md:grid-cols-2 lg:mt-[72px] lg:grid-cols-4 lg:gap-y-0 lg:pb-[120px]">
            @foreach ($content['items'] as $item)
                <li class="flex items-center gap-[15px] md:px-[30px] lg:border-white/30 {{ $loop->first ? 'lg:pl-[13px]' : 'lg:border-l' }}">
                    <span class="flex size-[38px] shrink-0 items-center justify-center text-[#c8a97e]"><x-icon :name="$item['icon']" class="size-[38px] stroke-[1.2]" /></span>
                    <div>
                        <h3 class="font-display text-xl font-semibold leading-6 tracking-[1px]">{{ $item['title'] }}</h3>
                        <p class="mt-1 max-w-[278px] font-sans text-sm leading-[16.8px]">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
        @endif
    </div>
</section>
@else
@php $sgt = in_array($content['fit'] ?? null, ['sgt', 'esc'], true); $esc = ($content['fit'] ?? null) === 'esc'; $stack = ! empty($content['stack_on_phone']); $short = ! empty($content['short_cards']); @endphp
<section @class(['pattern-lattice bg-brand-deep py-14 text-white lg:py-[90px]', 'lg:min-h-[var(--sec-h,1088px)]' => $sgt && ! $short, 'lg:min-h-[var(--sec-h,1034px)]' => $short]) @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="why-heading">
    <div @class(['container-site', 'max-md:!px-[25px]' => $sgt])>
        <div @class(['flex flex-col items-center gap-6 lg:flex-row lg:items-center lg:justify-between lg:px-2.5', 'lg:mx-auto lg:max-w-[1310px] lg:px-0' => $sgt])>
            <div>
            <x-section-heading id="why-heading" align="left" light :size="$esc ? 'b' : ($sgt ? 'why' : null)" :eyebrow="$content['eyebrow']" :heading="$content['heading']" class="{{ $sgt ? 'max-w-[732px] max-md:px-2.5' : 'max-w-[700px]' }} [&_p.mt-5]:font-tight">
            </x-section-heading>
            @if ($sgt)<p class="mt-5 max-w-[700px] text-center font-sans text-lg leading-[30.6px] max-lg:mx-auto lg:text-left {{ ! empty($content['hide_text_on_mobile']) ? 'max-md:hidden' : '' }}">{{ $content['text'] }}</p>@endif
            </div>
            <x-enquiry-link form="Start your journey" class="order-last inline-flex {{ $sgt ? 'leading-[18px] md:leading-7' : 'max-lg:hidden' }} min-h-[52px] shrink-0 items-center gap-3 bg-cta-dark px-5 text-lg font-medium hover:bg-cta lg:order-none lg:px-10">
                {{ $content['button'] }} <x-icon name="arrow-right" class="size-4" />
            </x-enquiry-link>
        </div>
        <p class="mt-5 {{ $sgt ? 'hidden' : 'max-w-[700px]' }} text-center max-lg:hidden font-tight text-lg leading-[27px] max-lg:mx-auto lg:px-2.5 lg:text-left">{{ $content['text'] }}</p>

        <div @class(['mt-8 grid gap-5 lg:mt-12', 'lg:grid-cols-[625px_1fr]' => ! $sgt, 'lg:mx-auto lg:mt-[66px] lg:max-w-[1310px] lg:grid-cols-[650px_640px] lg:gap-5' => $sgt])>
            {{-- Side by side (lg), the picture is as tall as the four boxes beside it: the box stretches to the row and the photo fills it, cropped not stretched. --}}
            <div @class(['relative h-[200px] sm:h-[420px]', 'hidden sm:block' => ! $sgt, 'lg:h-auto' => ! $sgt, 'lg:h-[544px]' => $sgt && ! $short, 'lg:h-[520px]' => $short])>
                <x-media :media="$images[$content['image']] ?? null" sizes="(min-width: 1024px) 625px, 100vw" class="absolute inset-0 size-full object-cover" />
            </div>
            {{-- A swipeable row on phones (the next box peeks in from the right); two columns from sm up. --}}
            @if ($sgt)
            {{-- A swipeable row on phones with the next box peeking in from the right; two columns from 768px. --}}
            <x-carousel class="min-w-0 {{ $stack ? '' : 'max-md:-mr-[25px]' }}" label="Why choose us" :dots="false" track="gap-4 md:grid md:grid-cols-2 md:gap-5 md:overflow-visible {{ $stack ? 'max-md:flex-col max-md:gap-5 max-md:overflow-visible' : '' }}">
                @foreach ($content['items'] as $item)
                    <li class="border border-brand/10 bg-brand-card p-5 text-center {{ $stack ? 'max-md:w-full max-md:min-h-[250px]' : 'max-md:w-[85%]' }} {{ $short ? 'lg:min-h-[250px]' : 'lg:min-h-[262px]' }}">
                        <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-bright">
                            <x-icon :name="$item['icon']" class="size-9" />
                        </span>
                        <h3 @class(['mt-5 font-bold', 'text-xl leading-5 tracking-[1px]' => ! $sgt, 'text-[18px] font-semibold leading-[18px] tracking-[0.9px]' => $sgt])>{{ $item['title'] }}</h3>
                        <p class="mt-5 font-sans text-[17px] font-normal leading-[25.5px] text-white">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </x-carousel>
            @else
            <x-carousel class="min-w-0" light label="Why choose us" track="{{ $sgt ? 'grid grid-cols-1 gap-5 overflow-visible sm:grid-cols-2' : 'gap-2.5 sm:grid sm:grid-cols-2 sm:gap-5' }}">
                @foreach ($content['items'] as $item)
                    <li @class(['w-[calc(100%-35px)] border border-brand/10 bg-brand-card p-5 text-center sm:w-auto', 'lg:min-h-[262px]' => $sgt])>
                        <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-bright">
                            <x-icon :name="$item['icon']" class="size-9" />
                        </span>
                        <h3 @class(['mt-5 font-bold', 'text-xl leading-5 tracking-[1px]' => ! $sgt, 'text-[18px] font-semibold leading-[18px] tracking-[0.9px]' => $sgt])>{{ $item['title'] }}</h3>
                        <p class="mt-5 font-tight text-base font-light leading-6 text-white/80">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </x-carousel>
            @endif
        </div>
    </div>
</section>
@endif

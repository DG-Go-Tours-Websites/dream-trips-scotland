{{-- Three review cards (437 wide) on a photo, each with a name chip and trip label (Small Group Tours).
     "tone" => "dark" (Luxury Tours): the photo fills only the top 500px and fades into navy; navy cards; each review has its own "label". --}}
@php $id = \Illuminate\Support\Str::slug($content['heading']); $esc = ($content['fit'] ?? null) === 'esc'; $stack = ! empty($content['stack_on_phone']); $dark = ($content['tone'] ?? null) === 'dark'; @endphp
<section @class(['relative isolate overflow-hidden bg-deep text-white max-md:px-[35px]', 'py-[90px] lg:min-h-[var(--sec-h,788px)]' => ! $dark, 'pb-14 pt-14 lg:min-h-[1272px] lg:bg-[linear-gradient(#fff_100px,#002540_100px)] lg:pb-[75px] lg:pt-[100px]' => $dark]) @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="{{ $id }}">
    @if ($dark)
        {{-- Larger screens: the old page plays its background video in a 500px band that fades into navy (the photo is its still frame); phones show neither. --}}
        <div class="relative hidden h-[500px] overflow-hidden lg:block">
            <x-media :media="$images[$content['image'] ?? 0] ?? null" alt="" sizes="100vw" class="absolute inset-0 size-full object-cover" />
            @if (! empty($content['video_id']))
                <div class="absolute inset-0" x-data="backgroundVideo({{ Js::from($content['video_id']) }})"></div>
            @endif
            <div class="absolute inset-0 bg-linear-to-b from-transparent to-deep"></div>
        </div>
    @else
    <x-media :media="$images[$content['image'] ?? 0] ?? null" alt="" sizes="100vw" class="absolute inset-0 -z-20 size-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-deep/70"></div>
    @endif
    <div @class(['mx-auto md:px-5', 'max-w-[1370px]' => ! $dark, 'relative max-w-[1440px] lg:-mt-[62px]' => $dark])>
        <x-section-heading :id="$id" size="a" semibold light :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" class="mx-auto max-w-[250px] md:max-w-none" />
        @if (! empty($content['rating']))
            <p class="mt-4 flex items-center justify-center gap-2 text-center font-tight text-xs font-light leading-3 md:text-sm md:leading-5"><x-stars class="text-star" /> {{ $content['rating'] }}</p>
        @endif
        {{-- A swipeable row on phones with the next card peeking in from the right (35px past the section padding); three columns from 768px. --}}
        <x-carousel label="Guest reviews" :dots="false" track="gap-4 md:grid md:grid-cols-3 md:gap-5 md:overflow-visible {{ $stack ? 'max-md:flex-col max-md:gap-5 max-md:overflow-visible' : '' }}" class="mt-10 {{ $stack ? '' : 'max-md:-mr-[35px]' }}">
            @foreach ($content['items'] as $item)
                <li class="flex flex-col border p-[10px] {{ $dark ? 'border-white/10 bg-[#0b293d] text-white' : 'border-[#1a384d]/30 bg-white text-heading' }} {{ $stack ? 'max-md:w-full' : 'max-md:w-[85%]' }} md:p-5">
                    <div class="flex items-center justify-between gap-5">
                        <x-icon name="quote" class="size-14 text-cta md:size-12" />
                        <img src="{{ asset('images/google-g.webp') }}" alt="Google review" width="40" height="40" class="size-10">
                    </div>
                    <blockquote class="mt-8 grow text-lg leading-[27px]"><p>{{ $item['quote'] }}</p></blockquote>
                    <div class="mt-10 border-t pt-5 {{ $dark ? 'border-white/10' : 'border-heading/20' }}">
                        <p @class(['px-2 font-ui text-base font-medium leading-4', 'md:font-sans md:font-normal md:leading-6' => ! $esc])>{{ $item['name'] }}</p>
                        <p @class(['mt-2 px-2 font-tight text-xs font-light leading-[14px] md:mt-0 md:text-sm', 'md:font-ui md:font-normal' => ! $esc, 'text-[#8ba6c1]' => $dark])>{{ $item['label'] ?? $content['label'] ?? '' }}</p>
                        <x-stars class="mt-[34px] px-2 text-star md:mt-6" />
                    </div>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

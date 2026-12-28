{{-- Photo beside a heading, quote, paragraphs, tick list and button. "image_side" is left or right. --}}
@php
    // "fit" => "sgt": the 635 x 578 photo and 625 wide text column of the old Small Group Tours page.
    $sgt = ($content['fit'] ?? null) === 'sgt';
    $right = ($content['image_side'] ?? 'left') === 'right';
    $id = \Illuminate\Support\Str::slug($content['heading']);
@endphp
<section @class(['py-14 lg:py-[90px]', 'lg:min-h-[778px]' => $sgt, 'bg-pale' => ($content['tone'] ?? 'wash') === 'wash', 'bg-white' => ($content['tone'] ?? 'wash') === 'white']) aria-labelledby="{{ $id }}">
    <div @class(['grid gap-10', 'container-site lg:grid-cols-2 lg:gap-[50px]' => ! $sgt, 'mx-auto max-w-[1330px] px-[25px] md:px-5 md:grid-cols-2 md:items-center md:gap-5 lg:grid-cols-[635px_625px] lg:justify-between lg:gap-[50px] lg:px-[65px]' => $sgt])>
        {{-- On wide screens the photo fills the height of the text, and is never shorter than 505px. --}}
        <div @class(['relative min-h-[260px] sm:min-h-[420px]', 'lg:min-h-[505px]' => ! $sgt, 'lg:min-h-[578px] max-md:!min-h-0 max-md:h-[200px]' => $sgt, 'lg:order-2' => $right])>
            <x-media :media="$images[$content['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 660px, 100vw" class="absolute inset-0 h-full w-full object-cover" />
        </div>
        <div @class(['self-center', 'max-md:text-center' => $sgt])>
            @if (! empty($content['eyebrow']))
                <p @class(['eyebrow-rule mb-6 inline-block text-xs font-medium uppercase tracking-[1.2px] text-[#2a2a2a]', 'leading-[22px]' => ! $sgt, 'leading-3' => $sgt])>{{ $content['eyebrow'] }}</p>
            @endif
            <h2 id="{{ $id }}" @class(['font-bold text-heading', 'text-[33px] leading-[1.1] tracking-[1.65px] lg:text-[44px] lg:tracking-[2.2px]' => ! $sgt, 'text-[36px] leading-[39.6px] tracking-[1.8px] md:text-[45px] md:leading-[49.5px] md:tracking-[2.25px]' => $sgt])>{{ $content['heading'] }}</h2>
            @if (! empty($content['quote']))
                <p @class(['mt-5 text-brand', 'text-lg leading-[27px]' => ! $sgt, 'text-base font-medium leading-[16.8px] tracking-[-0.16px] md:text-lg md:font-normal md:leading-[27px] md:tracking-normal' => $sgt])>{{ $content['quote'] }}</p>
            @endif
            @foreach ($content['paragraphs'] ?? [] as $paragraph)
                <p @class(['mt-4 text-lg', 'leading-[27px]' => ! $sgt, 'leading-[30.6px]' => $sgt])>{{ $paragraph }}</p>
            @endforeach
            @if (! empty($content['bullets']))
                <ul @class(['mt-6 space-y-3', 'max-md:px-[15px] max-md:text-left' => $sgt])>
                    @foreach ($content['bullets'] as $bullet)
                        <li @class(['flex items-start gap-3', 'text-lg leading-[27px]' => ! $sgt, 'text-sm leading-[21px] md:text-lg md:leading-[27px]' => $sgt])><x-icon name="check" class="mt-1.5 size-4 stroke-[3] text-brand" /> {{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
            @if (! empty($content['button']))
                <p @class(['mt-8', 'max-md:text-center' => $sgt])>
                    <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center justify-center bg-cta px-[30px] py-2 text-center text-lg font-medium leading-[18px] text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
                </p>
            @endif
        </div>
    </div>
</section>

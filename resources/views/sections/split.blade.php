{{-- Photo beside a heading, quote, paragraphs, tick list and button. "image_side" is left or right. --}}
@php
    $right = ($content['image_side'] ?? 'left') === 'right';
    $id = \Illuminate\Support\Str::slug($content['heading']);
@endphp
<section @class(['py-14 lg:py-[90px]', 'bg-pale' => ($content['tone'] ?? 'wash') === 'wash', 'bg-white' => ($content['tone'] ?? 'wash') === 'white']) aria-labelledby="{{ $id }}">
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:gap-[50px]">
        {{-- On wide screens the photo fills the height of the text, and is never shorter than 505px. --}}
        <div @class(['relative min-h-[260px] sm:min-h-[420px] lg:min-h-[505px]', 'lg:order-2' => $right])>
            <x-media :media="$images[$content['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 660px, 100vw" class="absolute inset-0 h-full w-full object-cover" />
        </div>
        <div class="self-center">
            @if (! empty($content['eyebrow']))
                <p class="eyebrow-rule mb-6 inline-block text-xs font-medium uppercase leading-[22px] tracking-[1.2px] text-[#2a2a2a]">{{ $content['eyebrow'] }}</p>
            @endif
            <h2 id="{{ $id }}" class="text-[33px] font-bold leading-[1.1] tracking-[1.65px] text-heading lg:text-[44px] lg:tracking-[2.2px]">{{ $content['heading'] }}</h2>
            @if (! empty($content['quote']))
                <p class="mt-5 text-lg leading-[27px] text-brand">{{ $content['quote'] }}</p>
            @endif
            @foreach ($content['paragraphs'] ?? [] as $paragraph)
                <p class="mt-4 text-lg leading-[27px]">{{ $paragraph }}</p>
            @endforeach
            @if (! empty($content['bullets']))
                <ul class="mt-6 space-y-3">
                    @foreach ($content['bullets'] as $bullet)
                        <li class="flex items-start gap-3 text-lg leading-[27px]"><x-icon name="check" class="mt-1.5 size-4 stroke-[3] text-brand" /> {{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
            @if (! empty($content['button']))
                <p class="mt-8">
                    <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center justify-center bg-cta px-8 py-2 text-center text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
                </p>
            @endif
        </div>
    </div>
</section>

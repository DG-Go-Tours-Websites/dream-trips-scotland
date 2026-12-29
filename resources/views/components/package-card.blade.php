{{--
    <x-package-card :package="$package" variant="plain|tinted" />
    "tinted" is the chauffeur style: grey body and a slightly smaller price.
--}}
@props(['package', 'variant' => 'plain', 'heading' => 'h4', 'md' => false, 'esc' => false, 'perks' => null])
@php $urgency = $package->urgencyText(); $perkList = $perks ?? $package->perks; @endphp
<article {{ $attributes->class('flex h-full flex-col shadow-card '.($md ? 'md:max-lg:min-h-[720px] lg:min-h-[685px] ' : '').($variant === 'tinted' ? 'bg-card' : 'bg-white')) }}>
    <x-media :media="$package->cardImage" :alt="$package->title" sizes="(min-width: 1024px) 450px, 90vw" class="h-[200px] w-full object-cover lg:h-[275px]" />
    <div class="flex grow flex-col p-[25px]">
        <{{ $heading }} @class(['text-[22px] leading-[26.4px] text-heading', 'font-semibold' => ! $esc, 'font-bold tracking-[1.1px]' => $esc])>
            <a href="/package/{{ $package->slug }}" class="hover:text-brand">{{ $package->title }}</a>
        </{{ $heading }}>

        @if ($package->booked_count || $package->review_count)
            <ul @class(['flex flex-wrap gap-x-4 gap-y-1 font-ui text-[10px] leading-[15px] text-[#0874b8] lg:text-xs lg:leading-[18px]', 'mt-6' => ! $md, 'mt-7' => $md])>
                @if ($package->booked_count)
                    <li class="flex items-center gap-1.5"><x-icon name="users" class="size-3.5" /> {{ $package->booked_count }} People Booked</li>
                @endif
                @if ($package->review_count)
                    <li class="flex items-center gap-1.5"><x-icon name="star" class="size-3.5 text-star" /> {{ $package->review_count }} {{ $package->review_noun }}</li>
                @endif
            </ul>
        @endif

        @if ($package->price)
            <p @class(['flex flex-wrap items-center gap-x-2.5', 'mt-3' => ! $md, 'mt-4' => $md])>
                @if ($package->regular_price && $package->regular_price > $package->price)
                    <span class="self-end pb-1 font-ui text-xs font-bold text-[#535353] lg:text-sm">From <s>${{ $package->regular_price }}</s></span>
                @else
                    <span class="self-end pb-1 font-ui text-xs font-bold text-[#535353] lg:text-sm">From</span>
                @endif
                <span @class(['font-display leading-[1.1] text-ink text-[30px]', 'font-bold' => true, 'lg:font-normal' => $esc, 'lg:text-[38px]' => $variant === 'plain' || $esc])>{{ $esc ? '' : '$' }}{{ $package->price }}</span>
                @if ($urgency)
                    <span class="flex items-center gap-1.5 font-ui text-[10px] text-urgent lg:text-xs"><x-icon name="clock" class="size-3.5" /> {{ $urgency }}</span>
                @endif
            </p>
        @endif

        @if ($perkList)
            <ul @class(['mt-6 hidden space-y-2 text-ink', 'lg:block' => ! $md, 'md:block' => $md, 'font-ui text-sm font-medium' => $variant === 'plain', 'text-[15px] font-medium' => $variant === 'tinted'])>
                @foreach ($perkList as $perk)
                    <li class="flex items-center gap-1.5"><x-icon name="check" class="size-3.5 stroke-[3] text-brand" /> {{ $perk }}</li>
                @endforeach
            </ul>
        @endif

        <div @class(['mt-auto', 'pt-5 lg:pt-6' => ! $md, 'pt-[17px] lg:pt-6' => $md])>
            <div @class(['flex flex-col gap-5 border-[#d1d1d1]', 'lg:flex-row lg:justify-between lg:border-t lg:pt-5' => ! $md, 'border-t pt-[22px] md:flex-row md:justify-between md:pt-5' => $md])>
                <x-enquiry-link form="Package quote" :package="$package" class="inline-flex min-h-[50px] items-center justify-center bg-cta px-8 {{ $md ? 'font-sans' : 'font-ui' }} text-xl font-medium uppercase text-white hover:bg-cta-hover lg:min-h-10 lg:min-w-[190px] {{ $esc ? 'lg:text-lg lg:leading-[30px]' : 'lg:text-base' }}">
                    Get Quote<span class="sr-only"> for {{ $package->title }}</span>
                </x-enquiry-link>
                <a href="/package/{{ $package->slug }}" class="inline-flex min-h-[50px] items-center justify-center gap-1.5 border border-brand-dark px-7 {{ $md ? 'font-sans' : 'font-ui' }} text-xl font-medium uppercase text-brand-dark hover:bg-brand-dark hover:text-white lg:min-h-10 lg:text-sm">
                    Details<span class="sr-only"> of {{ $package->title }}</span> <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    </div>
</article>

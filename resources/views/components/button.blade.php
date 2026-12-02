{{--
    <x-button href="/get-quote">Label</x-button>      renders a link
    <x-button type="submit">Label</x-button>          renders a button
    variant: cta | cta-dark | outline
--}}
@props(['href' => null, 'variant' => 'cta', 'type' => 'button'])
@php
    $classes = 'inline-flex min-h-[50px] items-center justify-center gap-2 px-10 py-3 text-center font-sans text-lg font-medium leading-none transition-colors '
        .match ($variant) {
            'cta-dark' => 'bg-cta-dark text-white hover:bg-cta',
            'outline' => 'border border-brand-dark text-brand-dark hover:bg-brand-dark hover:text-white',
            default => 'bg-cta text-white hover:bg-cta-hover',
        };
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif

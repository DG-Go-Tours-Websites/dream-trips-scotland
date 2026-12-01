{{-- Plain blue title band for pages without a photo opening. Holds the page's H1. --}}
@props(['title', 'text' => null])
<div class="pattern-lattice bg-brand-deep py-12 text-center text-white lg:py-16">
    <div class="container-site">
        <h1 class="text-[30px] font-bold leading-[1.2] tracking-[1.5px] lg:text-5xl lg:tracking-[2.4px]">{{ $title }}</h1>
        @if ($text)
            <p class="mx-auto mt-4 max-w-[760px] text-lg leading-[27px]">{{ $text }}</p>
        @endif
        {{ $slot }}
    </div>
</div>

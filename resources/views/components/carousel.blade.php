{{--
    <x-carousel label="Self drive packages" track="gap-5"> <li class="w-[85%]">…</li> </x-carousel>
    Slide widths are set on each <li>. The dots appear only when there is something to scroll.
--}}
@props(['label', 'track' => 'gap-5', 'autoplay' => 0, 'light' => false, 'dot' => 'w-6 lg:w-[82px]', 'dots' => true])
<div {{ $attributes }} x-data="carousel({ autoplay: {{ (int) $autoplay }} })"
     @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false"
     @touchstart.passive="paused = true" @touchend.passive="setTimeout(() => paused = false, 4000)">
    <ul class="track {{ $track }}" x-ref="track" aria-label="{{ $label }}" tabindex="0">
        {{ $slot }}
    </ul>
    @if ($dots)
    <div class="js-only mt-3 flex min-h-6 justify-center gap-2.5" x-show="pages > 1" x-cloak>
        <template x-for="i in pages" :key="i">
            <button type="button" class="flex h-6 items-center" @click="go(i - 1)"
                    :aria-label="`Show slide ${i}`" :aria-current="page === i - 1 ? 'true' : null">
                <span class="block h-1.5 {{ $dot }}"
                      :class="page === i - 1 ? '{{ $light ? 'bg-white' : 'bg-brand-bright' }}' : '{{ $light ? 'bg-white/25' : 'bg-brand-bright/20' }}'"></span>
            </button>
        </template>
    </div>
    @endif
</div>

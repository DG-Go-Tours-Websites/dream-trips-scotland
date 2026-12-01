{{--
    Responsive image from the media library.
    <x-media :media="$m" sizes="(min-width: 1024px) 33vw, 100vw" class="h-full w-full object-cover" />
    "eager" is for images visible when the page opens. A missing file shows a labelled placeholder.
--}}
@props(['media' => null, 'sizes' => '100vw', 'alt' => null, 'eager' => false])
@if ($media && ! $media->is_placeholder)
    <img {{ $attributes }}
         src="{{ $media->url(800) }}"
         srcset="{{ $media->srcset() }}"
         sizes="{{ $sizes }}"
         width="{{ $media->width }}"
         height="{{ $media->height }}"
         alt="{{ $alt ?? $media->alt }}"
         @if ($eager) fetchpriority="high" @else loading="lazy" @endif
         decoding="async">
@else
    <span {{ $attributes->merge(['class' => 'flex items-center justify-center bg-linear-to-br from-mist to-pale p-4 text-center font-ui text-xs text-brand-dark']) }}
          @if (($alt ?? $media?->alt) !== '') role="img" aria-label="{{ $alt ?? $media?->alt }}" @endif>
        <span>Image to be supplied<br>{{ $media?->source }}</span>
    </span>
@endif

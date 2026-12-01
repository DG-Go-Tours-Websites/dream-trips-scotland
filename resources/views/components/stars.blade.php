{{-- <x-stars :rating="5" class="text-star" size="size-4" /> --}}
@props(['rating' => 5, 'size' => 'size-4'])
<span {{ $attributes->class('inline-flex') }} role="img" aria-label="{{ $rating }} out of 5 stars">
    @for ($i = 0; $i < $rating; $i++)<x-icon name="star" :class="$size" />@endfor
</span>

{{--
    Eyebrow, H2 and optional intro used at the top of most sections.
    "size" picks the Small Group Tours scale (matched to the old page at each width, mobile / 768px and up):
    a 33/36.3 -> 48/52.8   b 33/39.6 -> 45/54   about 36/39.6 -> 45/49.5   pk 36/43.2 -> 45/54
    ga 36/39.6 -> 48/52.8  why 31/37.2 -> 45/54   cl 32/38.4 -> 45/54
    "intro" is the width class of the intro text (the default suits every other page).
--}}
@props(['semibold' => false, 'eyebrow' => null, 'heading', 'text' => null, 'light' => false, 'align' => 'center', 'id' => null, 'size' => null, 'intro' => 'max-w-[870px]'])
@php
    $centred = $align === 'center';
    $scale = [
        'a' => 'text-[33px] leading-[36.3px] tracking-[1.65px] md:text-[48px] md:leading-[52.8px] md:tracking-[2.4px]',
        'b' => 'text-[33px] leading-[39.6px] tracking-[1.65px] md:text-[45px] md:leading-[54px] md:tracking-[2.25px]',
        'about' => 'text-[36px] leading-[39.6px] tracking-[1.8px] md:text-[45px] md:leading-[49.5px] md:tracking-[2.25px]',
        'pk' => 'text-[36px] leading-[43.2px] tracking-[1.8px] md:text-[45px] md:leading-[54px] md:tracking-[2.25px]',
        'ga' => 'text-[36px] leading-[39.6px] tracking-[1.8px] md:text-[48px] md:leading-[52.8px] md:tracking-[2.4px]',
        'why' => 'text-[31px] leading-[37.2px] tracking-[1.55px] md:text-[45px] md:leading-[54px] md:tracking-[2.25px]',
        'cl' => 'text-[32px] leading-[38.4px] tracking-[1.6px] md:text-[45px] md:leading-[54px] md:tracking-[2.25px]',
    ][$size] ?? 'text-[33px] leading-[1.1] tracking-[1.65px] lg:text-5xl lg:tracking-[2.4px]';
@endphp
<div {{ $attributes->class(['text-center' => $centred, 'text-center lg:text-left' => ! $centred]) }}>
    @if ($eyebrow)
        <p @class([
            'eyebrow-rule mb-6 inline-block font-sans text-xs font-medium uppercase tracking-[1.2px]',
            'leading-[22px]' => ! $size,
            'leading-3' => $size,
            'text-white' => $light,
            'text-[#2a2a2a]' => ! $light,
            '[&::after]:mx-auto' => $centred,
            '[&::after]:mx-auto lg:[&::after]:mx-0' => ! $centred,
        ])>{{ $eyebrow }}</p>
    @endif
    <h2 @if ($id) id="{{ $id }}" @endif @class([
        'font-bold' => ! $semibold,
        'font-semibold' => $semibold,
        $scale,
        'text-white' => $light,
        'text-heading' => ! $light,
    ])>{{ $heading }}</h2>
    @if ($text)
        <p @class([
            'mt-5 text-lg',
            'leading-[27px]' => ! $size,
            'leading-[30.6px]' => $size,
            $intro,
            'mx-auto' => $centred,
            'mx-auto lg:mx-0' => ! $centred,
            'text-white' => $light,
        ])>{{ $text }}</p>
    @endif
</div>

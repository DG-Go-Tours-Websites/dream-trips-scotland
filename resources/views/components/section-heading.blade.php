{{-- Eyebrow, H2 and optional intro used at the top of most sections. --}}
@props(['eyebrow' => null, 'heading', 'text' => null, 'light' => false, 'align' => 'center', 'id' => null])
@php $centred = $align === 'center'; @endphp
<div {{ $attributes->class(['text-center' => $centred, 'text-center lg:text-left' => ! $centred]) }}>
    @if ($eyebrow)
        <p @class([
            'eyebrow-rule mb-6 inline-block font-sans text-xs font-medium uppercase leading-[22px] tracking-[1.2px]',
            'text-white' => $light,
            'text-[#2a2a2a]' => ! $light,
            '[&::after]:mx-auto' => $centred,
            '[&::after]:mx-auto lg:[&::after]:mx-0' => ! $centred,
        ])>{{ $eyebrow }}</p>
    @endif
    <h2 @if ($id) id="{{ $id }}" @endif @class([
        'text-[33px] font-bold leading-[1.1] tracking-[1.65px] lg:text-5xl lg:tracking-[2.4px]',
        'text-white' => $light,
        'text-heading' => ! $light,
    ])>{{ $heading }}</h2>
    @if ($text)
        <p @class([
            'mt-5 max-w-[870px] text-lg leading-[27px]',
            'mx-auto' => $centred,
            'mx-auto lg:mx-0' => ! $centred,
            'text-white' => $light,
        ])>{{ $text }}</p>
    @endif
</div>

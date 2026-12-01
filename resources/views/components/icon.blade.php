{{--
    <x-icon name="phone" class="size-4" />
    Built-in icons (App\Support\Icons) are drawn inline and take the current text colour;
    other names are shown from public/images/icons (white artwork for blue tiles).
--}}
@props(['name'])
@php
    $paths = \App\Support\Icons::PATHS;
    $file = "images/icons/{$name}.svg";
@endphp
@if (isset($paths[$name]))
    <svg {{ $attributes->merge(['class' => 'inline-block shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! $paths[$name] !!}</svg>
@elseif (preg_match('/^[a-z0-9-]+$/', $name) && file_exists(public_path($file)))
    <img {{ $attributes->merge(['class' => 'inline-block shrink-0']) }} src="{{ asset($file) }}" alt="" width="40" height="40" loading="lazy">
@endif

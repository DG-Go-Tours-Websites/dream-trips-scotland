{{--
    Base page. <x-layouts.app :title="…" :description="…" :image="$media" :breadcrumbs="['Page' => url]" noindex overlay>
    Use the "head" slot for page-specific tags such as image preloads.
--}}
@props(['title' => null, 'description' => null, 'image' => null, 'noindex' => false, 'ogType' => 'website', 'overlay' => false, 'landing' => null, 'breadcrumbs' => []])
@php
    $title = $title ?: site('default_seo_title', site('brand_name'));
    // Search results show about 60 characters; a longer title loses the " | Brand" ending rather than its keywords.
    $suffix = ' | '.site('brand_name');
    if (mb_strlen($title) > 60 && str_ends_with($title, $suffix)) {
        $title = mb_substr($title, 0, -mb_strlen($suffix));
    }
    $description = $description ?: site('default_meta_description');
    $image = $image ?: site()->media('default_social_media_id');
    $imageUrl = $image?->url(1200) ? url($image->url(1200)) : null;
    // Share tags use a 1.91:1 JPEG made from the same image; if it cannot be made, the WebP is used instead.
    $social = $imageUrl ? $image->social() : null;
    $shareUrl = $social ? url($social['url']) : $imageUrl;
    $shareAlt = ($image?->alt ?? '') !== '' ? $image->alt : $title;
    $canonical = url()->current();
    $noindex = $noindex || config('site.noindex');
    $favicon = site()->media('favicon_media_id')?->url(480);
    $logo = site()->media('logo_media_id')?->url();
    $organisation = array_filter([
        '@type' => 'TravelAgency',
        '@id' => url('/').'#organisation',
        'name' => site('brand_name'),
        'url' => url('/'),
        'logo' => $logo ? url($logo) : null,
        'image' => $imageUrl,
        'telephone' => site('phone'),
        'email' => site('email'),
        'address' => site('address') ? ['@type' => 'PostalAddress', 'streetAddress' => site('address')] : null,
        'sameAs' => array_values(array_filter(array_map(fn ($key) => site($key), ['facebook_url', 'instagram_url', 'pinterest_url', 'youtube_url']))) ?: null,
    ]);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ site('brand_name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if ($shareUrl)
        <meta property="og:image" content="{{ $shareUrl }}">
        @if ($social)
            <meta property="og:image:type" content="{{ $social['type'] }}">
            <meta property="og:image:width" content="{{ $social['width'] }}">
            <meta property="og:image:height" content="{{ $social['height'] }}">
        @endif
        <meta property="og:image:alt" content="{{ $shareAlt }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $shareUrl }}">
        <meta name="twitter:image:alt" content="{{ $shareAlt }}">
    @endif
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <link rel="icon" href="{{ $favicon ?: asset('favicon.png') }}" type="{{ $favicon ? 'image/webp' : 'image/png' }}">
    <meta name="theme-color" content="#012c49">
    <script>document.documentElement.classList.add('js')</script>
    <x-tracking-head />
    @foreach (['@fontsource/marcellus/files/marcellus-latin-400-normal.woff2', '@fontsource-variable/dm-sans/files/dm-sans-latin-wght-normal.woff2'] as $font)
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/'.$font) }}">
    @endforeach
    {{ $head ?? '' }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-json-ld :data="$organisation" />
    @if (request()->is('/'))
        <x-json-ld :data="['@type' => 'WebSite', '@id' => url('/').'#website', 'name' => site('brand_name'), 'url' => url('/'), 'inLanguage' => 'en', 'publisher' => ['@id' => url('/').'#organisation']]" />
    @endif
    @if ($breadcrumbs)
        @php $trail = ['Home' => url('/')] + $breadcrumbs; @endphp
        <x-json-ld :data="['@type' => 'BreadcrumbList', 'itemListElement' => collect($trail)->keys()->map(fn ($name, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $trail[$name]])->all()]" />
    @endif
    <x-custom-code placement="head" />
</head>
<body>
    <x-custom-code placement="body_start" />
    <a href="#main" class="sr-only z-[60] bg-white px-4 py-2 text-ink focus:not-sr-only focus:absolute focus:left-2 focus:top-2">Skip to content</a>
    <x-site.header :overlay="$overlay" :landing="$landing" />
    <main id="main">
        {{ $slot }}
    </main>
    <x-site.footer :landing="$landing" />
    @unless ($landing)
        <x-site.sticky-bar />
    @endunless
    <x-modal />
    <x-cookie-banner />
    <x-custom-code placement="body_end" />
</body>
</html>

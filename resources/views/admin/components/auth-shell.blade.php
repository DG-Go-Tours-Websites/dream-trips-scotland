{{-- The sign-in screens: a photo panel beside (above, on phones) the form that goes in the slot. --}}
@props(['title' => 'Sign in'])
@php
    // The photo is part of the media library; without it the panel is a plain navy gradient.
    $photo = \App\Models\Media::where('source', '2025/06/glencoe-valley')->first();
    $photo = $photo && ! $photo->is_placeholder ? $photo : null;
    $logo = site()->media('logo_media_id');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Admin</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite(['resources/css/admin.css', 'resources/js/admin-login.js'])
</head>
<body class="bg-white">
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,1.15fr)_minmax(420px,1fr)]">
        <aside class="relative isolate flex min-h-[200px] flex-col justify-between overflow-hidden bg-navy p-6 text-white sm:min-h-[260px] lg:min-h-screen lg:p-12">
            @if ($photo)
                <x-media :media="$photo" eager sizes="(min-width: 1024px) 58vw, 100vw" alt="" class="absolute inset-0 -z-20 size-full object-cover" />
            @endif
            <div class="absolute inset-0 -z-10 bg-linear-to-t from-navy via-navy/55 to-navy/25 lg:bg-linear-to-tr lg:from-navy/95 lg:via-navy/50 lg:to-navy/10"></div>

            <a href="/" class="block w-36 lg:w-48" aria-label="{{ site('brand_name') }} website">
                @if ($logo)
                    <x-media :media="$logo" eager sizes="200px" alt="{{ site('brand_name') }}" class="h-auto w-full" />
                @else
                    <span class="font-display text-2xl">{{ site('brand_name') }}</span>
                @endif
            </a>

            <div class="max-w-lg pt-10">
                <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] backdrop-blur">
                    <span class="size-1.5 rounded-full bg-[#ffb000]"></span> Staff area
                </p>
                <h2 class="font-display text-3xl leading-tight sm:text-4xl lg:text-5xl">Your Scotland tours, all in one place.</h2>
                <p class="mt-3 hidden text-lg text-white/85 sm:block">Packages, enquiries, pages and images, managed here.</p>
            </div>
        </aside>

        <main class="flex items-center justify-center px-5 py-10 sm:px-10 lg:px-14">
            <div class="w-full max-w-[400px]">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>

@props(['title', 'heading' => null])
@php
    $user = auth()->user();
    $logo = site()->media('logo_media_id');
    $newCount = $user ? \App\Models\Enquiry::where('status', 'new')->count() : 0;
    $nav = [
        ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
        ['Enquiries', route('admin.enquiries.index'), request()->routeIs('admin.enquiries.*')],
        ['Analytics', route('admin.analytics'), request()->routeIs('admin.analytics*')],
        ['Packages', route('admin.packages.index'), request()->routeIs('admin.packages.*')],
        ['Pages', route('admin.pages.index'), request()->routeIs('admin.pages.*')],
        ['Survey', route('admin.quiz.index'), request()->routeIs('admin.quiz.*')],
    ];
    foreach (\App\Admin\ContentTypes::all() as $key => $type) {
        $nav[] = [$type['label'], route('admin.content.index', $key), request()->route('type') === $key];
    }
    array_push($nav,
        ['Images', route('admin.media.index'), request()->routeIs('admin.media.*')],
        ['Site settings', route('admin.settings.edit'), request()->routeIs('admin.settings.*')],
        ['reCAPTCHA', route('admin.recaptcha.edit'), request()->routeIs('admin.recaptcha.*')],
        ['GHL Integration', route('admin.ghl.edit'), request()->routeIs('admin.ghl.*')],
        ['Google Sheets', route('admin.sheets.edit'), request()->routeIs('admin.sheets.*')],
        ['Security', route('admin.security.edit'), request()->routeIs('admin.security.*')],
        ['History', route('admin.history'), request()->routeIs('admin.history*')],
        ['Trash', route('admin.trash.index'), request()->routeIs('admin.trash.*')],
    );
    // Keys and sign-in rules are for Admins only, so Editors do not see these tabs.
    if (! $user?->isAdmin()) {
        $nav = array_values(array_filter($nav, fn ($item) => ! in_array($item[0], ['reCAPTCHA', 'GHL Integration', 'Google Sheets', 'Security'], true)));
    }
    if ($user?->isAdmin()) {
        array_splice($nav, -3, 0, [['Admin users', route('admin.users.index'), request()->routeIs('admin.users.*')]]);
        // Scripts run in every visitor's browser, so only Admins see this tab.
        array_splice($nav, array_search('Site settings', array_column($nav, 0), true) + 1, 0, [['Header & Footer', route('admin.snippets.index'), request()->routeIs('admin.snippets.*')]]);
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="media-picker" content="{{ route('admin.media.picker', absolute: false) }}">
    <meta name="media-upload" content="{{ route('admin.media.store', absolute: false) }}">
    <title>{{ $title }} | Admin</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    <div class="lg:flex lg:min-h-screen">
        <aside class="bg-navy text-white lg:w-56 lg:shrink-0" x-data="{ menu: false }">
            <div class="flex items-center justify-between gap-3 p-4">
                <a href="{{ route('admin.dashboard') }}" class="block w-36" aria-label="{{ site('brand_name') }} dashboard">
                    @if ($logo)
                        <x-media :media="$logo" eager sizes="144px" alt="{{ site('brand_name') }}" class="h-auto w-full" />
                    @else
                        <span class="font-bold">{{ site('brand_name') }}</span>
                    @endif
                </a>
                <button type="button" class="btn btn-small border-white/30 bg-transparent lg:hidden" @click="menu = !menu" :aria-expanded="menu">Menu</button>
            </div>
            <nav aria-label="Admin" class="px-2 pb-4 max-lg:hidden" :class="menu && '!block'">
                <ul>
                    @foreach ($nav as [$label, $url, $current])
                        <li>
                            <a href="{{ $url }}" @class(['flex items-center justify-between rounded-md px-3 py-2', 'bg-white/15 font-semibold' => $current, 'hover:bg-white/10' => ! $current]) @if ($current) aria-current="page" @endif>
                                {{ $label }}
                                @if ($label === 'Enquiries' && $newCount)
                                    <span class="badge badge-amber">{{ $newCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 border-t border-white/20 px-3 pt-4 text-sm">
                    <p class="break-words text-white/80">{{ $user->name }}</p>
                    <a href="{{ route('admin.account') }}" @class(['mt-1 block underline', 'font-semibold' => request()->routeIs('admin.account*')])>My account</a>
                    <a href="/" class="mt-2 block underline" target="_blank" rel="noopener">View website</a>
                    <form method="post" action="{{ route('admin.logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="underline">Sign out</button>
                    </form>
                </div>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 p-4 lg:p-8">
            <div class="mx-auto max-w-6xl">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <h1 class="text-2xl font-bold">{{ $heading ?? $title }}</h1>
                    <div class="flex flex-wrap gap-2">{{ $actions ?? '' }}</div>
                </div>

                @isset($restoredDraft)
                    <div class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900" role="status">
                        <p><strong>Your unsaved changes were restored.</strong> You were signed out for inactivity before saving, so we kept them as a draft ({{ $restoredDraft->updated_at->diffForHumans() }}). Review them below and press Save to keep them. Nothing on the website changes until you do.</p>
                        <form method="post" action="{{ route('admin.session.draft.destroy') }}" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="path" value="{{ $restoredDraft->path }}">
                            <button type="submit" class="btn btn-small" data-confirm="Discard the restored changes and go back to the saved version?">Discard restored changes</button>
                        </form>
                    </div>
                @endisset
                @if (session('status'))
                    <p class="mb-4 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-green-900" role="status">{{ session('status') }}</p>
                @endif
                @if (session('error'))
                    <p class="mb-4 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-red-900" role="alert">{{ session('error') }}</p>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-red-900" role="alert">
                        <p class="font-semibold">Nothing was saved. Please fix:</p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    <x-admin::picker />
    <x-admin::idle-timeout />
</body>
</html>

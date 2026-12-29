{{-- A designed page (sections from the page_sections table) or a text page (pages.body). --}}
@php
    $first = $sections->first();
    $overlay = ($first['type'] ?? null) === 'hero';
    // A page with an active "landing" section drops the menu and big footer (no view; its data is the top bar tagline and button).
    $landing = $page->sections->where('key', 'landing')->where('is_active', true)->first()?->data;
    $hero = $overlay ? ($images[$first['content']['image'] ?? 0] ?? null) : null;
@endphp
<x-layouts.app :title="$page->seo_title" :description="$page->meta_description" :image="$page->socialImage" :noindex="$page->noindex" :overlay="$overlay" :landing="$landing"
               :breadcrumbs="$page->slug === 'home' ? [] : [$page->title => url($page->slug)]">
    @if ($hero?->url())
        <x-slot:head>
            <link rel="preload" as="image" href="{{ $hero->url(800) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
        </x-slot:head>
    @endif

    @if (($landing['topbar'] ?? null) === 'dark')
        {{-- Luxury Tours: the short rule under every eyebrow is blue / gold / blue. --}}
        <style>.eyebrow-rule::after{background:linear-gradient(to right,var(--color-brand) 0 18px,transparent 18px 26px,#c8a97e 26px 44px,transparent 44px 52px,var(--color-brand) 52px 70px)}</style>
    @endif

    @if ($page->body && ! $overlay)
        <x-page-banner :title="$page->title" />
        <div class="container-site py-12 lg:py-20">
            <x-prose :html="$page->body" class="mx-auto max-w-[1300px]" />
        </div>
    @endif

    {{-- Order follows the section sort order. A section switched off in the admin is skipped; "hide_on_mobile" hides one below 640px. --}}
    @foreach ($sections as $section)
        @if ($section['content']['hide_on_mobile'] ?? false)
            <div class="hidden sm:block">
                @include("sections.{$section['type']}", ['content' => $section['content']] + $section['data'])
            </div>
        @else
            @include("sections.{$section['type']}", ['content' => $section['content']] + $section['data'])
        @endif
    @endforeach

    {{-- A text page with a photo opening shows its text after it. --}}
    @if ($page->body && $overlay)
        <div class="container-site py-12 lg:py-20">
            <x-prose :html="$page->body" class="mx-auto max-w-[1300px]" />
        </div>
    @endif
</x-layouts.app>

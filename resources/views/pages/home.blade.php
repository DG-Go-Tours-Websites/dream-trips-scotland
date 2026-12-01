{{-- Home page. Each section is a partial in pages/home; wording comes from the page_sections table. --}}
@php $hero = $images[$sections['hero']['image'] ?? 0] ?? null; @endphp
<x-layouts.app :title="$page->seo_title" :description="$page->meta_description" :image="$page->socialImage" :noindex="$page->noindex">
    @if ($hero?->url())
        <x-slot:head>
            <link rel="preload" as="image" href="{{ $hero->url(800) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
        </x-slot:head>
    @endif

    {{-- Order follows the page_sections sort order. A section switched off in the admin is skipped. --}}
    @foreach ($sections as $key => $content)
        @if ($key !== 'quiz')
            @includeIf("pages.home.{$key}", ['content' => $content])
        @endif
    @endforeach
</x-layouts.app>

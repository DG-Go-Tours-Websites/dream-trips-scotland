<x-layouts.app :title="$article->seo_title ?: $article->title" :description="$article->meta_description ?: $article->excerpt"
               :image="$article->image" :noindex="$article->noindex"
               :breadcrumbs="['Travel Guides' => url('travel-guides'), $article->title => url($article->slug)]">
    <x-page-banner :title="$article->title">
        @if ($article->published_on)
            <p class="mt-4 text-base"><time datetime="{{ $article->published_on->toDateString() }}">{{ $article->published_on->format('F j, Y') }}</time></p>
        @endif
    </x-page-banner>

    <article class="container-site py-12 lg:py-16">
        <div class="mx-auto max-w-3xl">
            @if ($article->image?->url())
                <x-media :media="$article->image" eager sizes="(min-width: 800px) 768px, 100vw" class="mb-10 h-auto max-h-[460px] w-full object-cover" />
            @endif
            <x-prose :html="$article->body ?? ''" />
            <p class="mt-10 text-center">
                <x-enquiry-link form="Article quote" class="inline-flex min-h-[50px] items-center bg-cta px-10 text-lg font-medium text-white hover:bg-cta-hover">Get Free Quote</x-enquiry-link>
            </p>
        </div>
    </article>

    @if ($others->isNotEmpty())
        @include('sections.articles', ['content' => ['heading' => 'Our Articles', 'more' => 'Read More'], 'articles' => $others])
    @endif
</x-layouts.app>

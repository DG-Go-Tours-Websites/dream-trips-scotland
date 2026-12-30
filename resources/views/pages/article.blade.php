<x-layouts.app :title="$article->seo_title ?: $article->title" :description="$article->meta_description ?: $article->excerpt"
               :image="$article->image" :noindex="$article->noindex" og-type="article"
               :breadcrumbs="['Travel Guides' => url('travel-guides'), $article->title => url($article->slug)]">
    <x-json-ld :data="array_filter([
        '@type' => 'BlogPosting',
        'headline' => $article->title,
        'description' => $article->meta_description ?: $article->excerpt,
        'image' => $article->image?->url(1200) ? url($article->image->url(1200)) : null,
        'datePublished' => $article->published_on?->toDateString(),
        'dateModified' => $article->updated_at?->toDateString(),
        'mainEntityOfPage' => url($article->slug),
        'author' => ['@id' => url('/').'#organisation'],
        'publisher' => ['@id' => url('/').'#organisation'],
    ])" />
    <x-page-banner :title="$article->title">
        @if ($article->published_on)
            <p class="mt-4 text-base"><time datetime="{{ $article->published_on->toDateString() }}">{{ $article->published_on->format('F j, Y') }}</time></p>
        @endif
    </x-page-banner>

    <article class="container-site py-12 lg:py-16">
        <div class="mx-auto max-w-[1300px]">
            @if ($article->image?->url())
                <x-media :media="$article->image" eager sizes="(min-width: 1340px) 1300px, 100vw" class="mb-10 h-auto max-h-[460px] w-full object-cover" />
            @endif
            <x-prose :html="$article->body ?? ''" class="prose-article" />
            <p class="mt-10 text-center">
                <x-enquiry-link form="Article quote" class="inline-flex min-h-[50px] items-center bg-cta px-10 text-lg font-medium text-white hover:bg-cta-hover">Get Free Quote</x-enquiry-link>
            </p>
        </div>
    </article>

    @if ($others->isNotEmpty())
        @include('sections.articles', ['content' => ['heading' => 'Our Articles', 'more' => 'Read More'], 'articles' => $others])
    @endif
</x-layouts.app>

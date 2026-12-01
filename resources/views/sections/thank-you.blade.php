{{-- Shown after an enquiry. --}}
<x-page-banner :title="$content['heading']" />
<section class="bg-white py-12 lg:py-16" aria-labelledby="thanks-heading">
    <div class="container-site text-center">
        @if (($art = $images[$content['image'] ?? 0] ?? null)?->url())
            <x-media :media="$art" sizes="(min-width: 1024px) 1024px, 100vw" class="mx-auto mb-10 h-auto w-full max-w-[1024px]" />
        @endif
        <h2 id="thanks-heading" class="text-[28px] font-bold text-cta-dark lg:text-4xl">{{ $content['subheading'] }}</h2>
        @foreach ($content['paragraphs'] as $paragraph)
            <p class="mx-auto mt-5 max-w-[860px] text-lg leading-[27px]">{{ $paragraph }}</p>
        @endforeach
    </div>
</section>

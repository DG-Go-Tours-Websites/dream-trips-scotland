<section @class(['bg-white py-14 lg:py-[90px]', 'max-md:hidden' => ! empty($content['hide_on_mobile'])]) aria-labelledby="articles-heading">
    <div class="container-site">
        <x-section-heading id="articles-heading" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text'] ?? null" />
        <x-carousel class="mt-8 lg:mt-12" label="Latest articles" track="gap-2.5 lg:gap-[30px]">
            @foreach ($articles as $article)
                <li class="flex w-full flex-col sm:w-[calc((100%-10px)/2)] lg:w-[calc((100%-60px)/3)]">
                    <x-media :media="$article->image" sizes="(min-width: 1024px) 400px, 100vw" class="h-[240px] w-full object-cover" />
                    <div class="grow bg-[#f1f4f7] p-[30px]">
                        <p class="flex items-center gap-2 text-base text-[#54595f]">
                            <x-icon name="calendar" class="size-4 text-cta" />
                            <time datetime="{{ $article->published_on?->toDateString() }}">{{ $article->published_on?->format('F j, Y') }}</time>
                        </p>
                        <h3 class="mt-4 text-xl font-semibold leading-6 text-brand-deep"><a href="/{{ $article->slug }}">{{ $article->title }}</a></h3>
                        <a href="/{{ $article->slug }}" class="mt-4 inline-flex min-h-6 items-center gap-2 text-[15px] font-medium uppercase text-cta-dark">
                            {{ $content['more'] }}<span class="sr-only">: {{ $article->title }}</span> <x-icon name="arrow-right" class="size-3.5" />
                        </a>
                    </div>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

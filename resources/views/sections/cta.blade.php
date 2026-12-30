<section class="relative isolate bg-pale py-14 lg:pb-[130px] lg:pt-[90px]" aria-labelledby="cta-heading">
    @if (($art = $images[$content['image']] ?? null)?->url())
        <img src="{{ $art->url() }}" alt="{{ $art->alt }}" width="{{ $art->width }}" height="{{ $art->height }}" loading="lazy" class="absolute inset-x-0 bottom-0 -z-10 h-auto w-full">
    @endif
    <div class="container-site text-center">
        <x-section-heading id="cta-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" class="[&>p]:max-w-[860px]" />
        <ul class="mt-7 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs text-[#1f1f1f] lg:text-[15px]">
            @foreach ($content['trust'] as $item)
                <li class="flex items-center gap-2"><x-icon :name="$item['icon']" class="size-4 text-cta" /> {{ $item['text'] }}</li>
            @endforeach
        </ul>
        <p class="mt-8">
            <x-enquiry-link form="Plan my tour" class="inline-flex min-h-[50px] items-center bg-cta px-10 text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

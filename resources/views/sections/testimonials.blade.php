<section class="bg-deep text-white" aria-labelledby="testimonials-heading">
    @if (! empty($content['video_id']))
        <div class="relative hidden h-[500px] overflow-hidden bg-white lg:block">
            <div class="absolute inset-0" x-data="backgroundVideo({{ Js::from($content['video_id']) }})"></div>
            <div class="absolute inset-0 bg-linear-to-b from-transparent to-deep"></div>
        </div>
    @endif
    <div class="container-site pb-14 pt-10 lg:pb-[90px] lg:pt-9">
        <x-section-heading id="testimonials-heading" light :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" />
        <p class="mt-5 flex flex-wrap items-center justify-center gap-2 font-tight text-sm font-light">
            <span class="flex text-star" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="size-4" />@endfor</span>
            {{ $content['rating'] }}
        </p>

        <x-carousel class="mt-10 lg:mt-14" light label="Guest reviews" :autoplay="7000" track="gap-2.5 lg:gap-10 lg:px-5">
            @foreach ($testimonials as $review)
                <li class="flex w-[calc(100%-35px)] flex-col border border-[#1a384d]/30 bg-heading p-5 shadow-lg sm:w-[calc((100%-10px)/2)] lg:w-[calc((100%-80px)/3)]">
                    <div class="flex items-start justify-between">
                        <x-icon name="quote" class="size-10 text-cta-dark" />
                        <img src="{{ asset('images/google-g.webp') }}" alt="Google review" width="40" height="40" loading="lazy">
                    </div>
                    <blockquote class="mt-4 grow text-[15px] leading-[22.5px]"><p>{{ $review->quote }}</p></blockquote>
                    <div class="mt-5 flex flex-wrap items-center gap-3 border-t border-white/10 pt-5">
                        @if ($review->image && ! $review->image->is_placeholder)
                            <img src="{{ $review->image->url() }}" alt="{{ $review->image->alt }}" width="33" height="33" class="size-[33px] rounded-full object-cover max-md:hidden" loading="lazy">
                        @endif
                        <div class="grow">
                            <p class="font-ui text-base font-medium leading-4">{{ $review->name }}</p>
                            <p class="mt-1 font-tight text-sm font-light leading-[14px] text-[#8ba6c1]">{{ $review->trip }}</p>
                        </div>
                        <p class="flex text-star" role="img" aria-label="{{ $review->rating }} out of 5 stars">
                            @for ($i = 0; $i < $review->rating; $i++)<x-icon name="star" class="size-3.5" />@endfor
                        </p>
                    </div>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

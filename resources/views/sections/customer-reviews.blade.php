{{-- White review cards with the reviewer's photo. --}}
<section class="bg-white py-14 lg:py-[80px]" @if (! empty($content['heading'])) aria-labelledby="customers-heading" @else aria-label="{{ $content['label'] ?? 'Customer reviews' }}" @endif>
    <div class="container-site">
        @if (! empty($content['heading']))
            <h2 id="customers-heading" class="text-center text-[30px] font-bold leading-[1.2] text-heading lg:text-[40px]">{{ $content['heading'] }}</h2>
        @endif
        <x-carousel class="mt-10" label="Customer reviews" track="gap-2.5">
            @foreach ($testimonials as $review)
                <li class="w-[88%] bg-card px-5 py-6 text-center font-ui sm:w-[calc((100%-10px)/2)] lg:w-[calc((100%-20px)/3)]">
                    <div class="relative">
                        <x-icon name="quote" class="absolute right-0 top-0 size-9 text-brand" />
                        @if ($review->image && ! $review->image->is_placeholder)
                            <img src="{{ $review->image->url() }}" alt="" width="64" height="64" class="mx-auto size-16 rounded-full object-cover" loading="lazy">
                        @else
                            <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-pale text-lg font-semibold text-brand-dark" aria-hidden="true">{{ \Illuminate\Support\Str::substr($review->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <p class="mt-3 text-base">{{ $review->name }}</p>
                    <x-stars :rating="$review->rating" class="mt-1 text-star" />
                    <p class="mt-1 text-xs text-muted">{{ $review->date_label }}</p>
                    @if ($review->title)
                        <h3 class="mt-4 font-ui text-base font-semibold">{{ $review->title }}</h3>
                    @endif
                    <blockquote class="mt-4 text-sm italic leading-6 text-muted"><p>{{ $review->quote }}</p></blockquote>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

{{-- Overall rating beside a row of dated reviews. --}}
<section class="bg-white py-12" aria-label="Traveller reviews">
    <div class="container-site grid items-center gap-8 lg:grid-cols-[220px_1fr]">
        <div class="text-center font-ui">
            <p class="text-xl font-bold">{{ $content['heading'] }}</p>
            <x-stars class="mt-1 text-trust" size="size-9" />
            <p class="mt-1 text-sm font-semibold">{{ $content['count'] }}</p>
        </div>
        <x-carousel class="min-w-0" label="Reviews" track="gap-5">
            @foreach ($testimonials as $review)
                <li class="w-[calc(100%-53px)] p-2 font-ui sm:w-[calc((100%-20px)/2)] lg:w-[calc((100%-40px)/3)]">
                    <div class="flex items-center justify-between gap-3">
                        <x-stars :rating="$review->rating" class="text-cta-dark" />
                        <p class="text-xs font-semibold">{{ $review->date_label }}</p>
                    </div>
                    <h3 class="mt-4 font-ui text-base font-bold leading-6">{{ $review->title }}</h3>
                    <blockquote class="mt-3 text-sm font-medium leading-6"><p>{{ $review->quote }}</p></blockquote>
                    <p class="mt-4 w-fit border-t-2 border-[#c4c8d0] pt-3 text-sm font-semibold">{{ $review->name }}</p>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

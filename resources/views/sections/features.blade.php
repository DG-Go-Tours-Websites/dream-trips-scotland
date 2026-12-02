<section class="hidden bg-white py-10 sm:block" aria-label="Why book with us">
    <div class="mx-auto max-w-site">
        <x-carousel label="Our promises" track="lg:grid lg:grid-cols-4" dot="w-8">
            @foreach ($content['items'] as $item)
                <li class="flex w-full flex-col items-center gap-3 px-6 text-center lg:w-auto lg:flex-row lg:items-start lg:gap-[9px] lg:border-r lg:border-[#e5e9ee] lg:px-0 lg:pr-3 lg:text-left lg:last:border-r-0">
                    <span class="flex size-[55px] shrink-0 items-center justify-center bg-brand-bright text-white">
                        <x-icon :name="$item['icon']" class="size-9" />
                    </span>
                    <div>
                        <h2 class="text-lg font-semibold leading-[21.6px] text-brand-dark">{{ $item['title'] }}</h2>
                        <p class="mt-1 text-sm leading-[16.8px] text-muted">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

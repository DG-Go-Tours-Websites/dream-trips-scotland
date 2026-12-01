{{-- Blue strip of three promises below the opening of a page. --}}
<section class="bg-brand-deep py-8 text-white" aria-label="Why book with us">
    <ul class="container-site grid gap-6 md:grid-cols-3 md:gap-0">
        @foreach ($content['items'] as $item)
            <li class="flex flex-col items-center gap-3 px-2 text-center md:flex-row md:items-start md:border-r md:border-white/25 md:px-6 md:text-left md:last:border-r-0">
                <x-icon :name="$item['icon']" class="mt-1 size-8" />
                <div>
                    <h2 class="text-xl font-semibold leading-6">{{ $item['title'] }}</h2>
                    <p class="mt-1 text-sm leading-[19px]">{{ $item['text'] }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</section>

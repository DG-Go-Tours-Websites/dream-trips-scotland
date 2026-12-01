{{-- Four short promises on a blue strip. --}}
<section class="bg-brand-deep py-10 text-white" aria-label="What you can count on">
    <ul class="container-site grid grid-cols-2 gap-8 lg:grid-cols-4">
        @foreach ($content['items'] as $item)
            <li class="flex flex-col items-center gap-3 text-center">
                <span class="flex size-[70px] items-center justify-center rounded-full bg-cta"><x-icon :name="$item['icon']" class="size-9" /></span>
                <h2 class="text-lg font-semibold leading-6 lg:text-xl">{{ $item['title'] }}</h2>
            </li>
        @endforeach
    </ul>
</section>

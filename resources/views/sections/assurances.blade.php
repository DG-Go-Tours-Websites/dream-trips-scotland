{{-- Four short promises as icon boxes on a blue band: a swipeable row on phones (the next box peeks in 25px), four across on desktop. --}}
<section class="bg-brand-deep py-10 text-white lg:py-14" aria-label="What you can count on">
    <div class="container-site">
        <x-carousel label="What you can count on" light track="gap-2.5 sm:grid sm:grid-cols-2 sm:gap-5 lg:grid-cols-4">
            @foreach ($content['items'] as $item)
                <li class="flex w-[calc(100%-35px)] flex-col items-center gap-3 rounded-lg border border-white/15 bg-white/5 px-5 py-7 text-center sm:w-auto">
                    <span class="flex size-[70px] items-center justify-center rounded-full bg-cta"><x-icon :name="$item['icon']" class="size-9" /></span>
                    <h2 class="text-lg font-semibold leading-6 lg:text-xl">{{ $item['title'] }}</h2>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

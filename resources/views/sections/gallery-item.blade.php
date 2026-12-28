<li class="relative isolate flex h-[240px] items-end overflow-hidden p-4 lg:p-[30px] {{ $extra ?? '' }}">
    <x-media :media="$images[$item['image']] ?? null" sizes="(min-width: 1024px) 690px, 50vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-linear-to-b from-transparent from-55% to-black/75"></div>
    <h3 class="font-sans text-lg font-bold uppercase leading-[18px] tracking-[0.5px] text-white md:font-display md:font-semibold md:leading-[22px] md:tracking-[1.1px] lg:text-[22px]">{{ $item['title'] }}</h3>
</li>

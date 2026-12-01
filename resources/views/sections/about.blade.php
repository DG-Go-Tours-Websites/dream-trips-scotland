<section class="bg-wash py-11 lg:py-[100px]" aria-labelledby="about-heading">
    <div class="container-site grid items-center gap-14 lg:grid-cols-[616px_1fr] lg:gap-[50px]">
        <div class="relative min-w-0">
            <x-media :media="$images[$content['image']] ?? null" sizes="(min-width: 1024px) 616px, 100vw" class="h-[200px] w-full object-cover sm:h-[360px] lg:h-[622px]" />
            <p class="absolute bottom-3 left-2.5 flex w-[170px] flex-col items-center border border-white/15 bg-brand-deep/80 p-2.5 text-white shadow-md lg:bottom-5 lg:left-5 lg:w-[230px] lg:px-3 lg:py-5">
                <span class="font-figure text-2xl font-semibold leading-none lg:text-[56px]">{{ $content['stat_value'] }}</span>
                <span class="font-tight text-[10px] leading-[25px] lg:text-base lg:leading-10">{{ $content['stat_label'] }}</span>
            </p>
        </div>

        <div class="min-w-0">
            <p class="eyebrow-rule mb-6 inline-block font-label text-xs font-medium uppercase leading-[22px] tracking-[1.2px] text-[#2a2a2a]">{{ $content['eyebrow'] }}</p>
            <h2 id="about-heading" class="text-4xl font-bold leading-[1.1] tracking-[1.8px] text-heading lg:text-5xl lg:tracking-[2.4px]">{{ $content['heading'] }}</h2>
            <p class="mt-6 hidden text-lg font-medium tracking-[-0.18px] text-brand lg:block">{{ $content['quote'] }}</p>
            <p class="mt-6 hidden text-lg leading-[27px] lg:block">{{ $content['text'] }}</p>
            <p class="mt-6 text-lg leading-[27px] lg:hidden">{{ $content['text_mobile'] }}</p>
            <ul class="mt-6 space-y-2 text-sm lg:mt-8 lg:space-y-3.5 lg:text-[17px]">
                @foreach ($content['points'] as $point)
                    <li class="flex items-center gap-2"><x-icon name="check" class="size-3.5 stroke-[3.5] text-brand" /> <span class="min-w-0">{{ $point }}</span></li>
                @endforeach
            </ul>
            <x-enquiry-link form="Instant quote" class="mt-6 inline-flex min-h-[49px] items-center bg-cta px-10 text-lg font-medium leading-none text-white hover:bg-cta-dark">{{ $content['button'] }}</x-enquiry-link>
        </div>
    </div>
</section>

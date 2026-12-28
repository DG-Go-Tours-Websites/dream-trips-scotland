<section class="bg-white py-14 lg:py-[90px]" aria-labelledby="journeys-heading">
    <div class="container-site">
        <x-section-heading id="journeys-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" class="max-md:[&>p.mt-5]:hidden" />
    </div>
    {{-- The cards run edge to edge; their height grows with the screen so the photos keep their shape. --}}
    <div class="mt-12 lg:mt-[74px]">
        <x-carousel label="Ways to explore Scotland" track="gap-2.5 px-[25px] scroll-px-[25px] lg:gap-5 lg:px-0 lg:scroll-px-0">
            @foreach ($tourTypes as $type)
                <li class="relative isolate flex h-[400px] w-[calc(100vw-60px)] max-w-[420px] flex-col justify-end overflow-hidden p-[15px] text-white lg:h-[clamp(500px,34vw,680px)] lg:w-[calc((100%-40px)/3)] lg:max-w-none lg:p-[25px]">
                    <x-media :media="$type->image" sizes="(min-width: 1024px) 33vw, 300px" class="absolute inset-0 -z-20 h-full w-full object-cover" />
                    <div class="absolute inset-0 -z-10 bg-linear-to-b from-transparent from-40% to-black to-95%"></div>
                    <h3 class="text-[22px] font-semibold tracking-[1.1px] lg:text-[28px] lg:leading-7 lg:tracking-[1.4px]">
                        <a href="/{{ $type->slug }}">{{ $type->name }}</a>
                    </h3>
                    <p class="mt-1 font-tight text-[13px] leading-[22.75px]">{{ $type->tagline }}</p>
                    <p class="mt-2.5 font-tight text-xs leading-[21px] text-mist">{{ $type->best_for }}</p>
                    <x-enquiry-link form="{{ $type->name }} quote" class="mt-3 flex min-h-[52px] w-full items-center justify-center border border-white px-8 text-center font-ui text-xl font-medium uppercase leading-[30px] hover:bg-white hover:text-ink whitespace-nowrap lg:min-h-11 lg:w-auto lg:self-start lg:px-[30px] lg:text-sm">
                        {{ $content['button'] }}<span class="sr-only">: {{ $type->name }}</span>
                    </x-enquiry-link>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

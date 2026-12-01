<section class="pattern-lattice bg-brand-deep py-14 text-white lg:py-[90px]" aria-labelledby="why-heading">
    <div class="container-site">
        <div class="flex flex-col items-center gap-6 lg:flex-row lg:items-center lg:justify-between lg:px-2.5">
            <x-section-heading id="why-heading" align="left" light :eyebrow="$content['eyebrow']" :heading="$content['heading']" class="max-w-[700px] [&_p.mt-5]:font-tight">
            </x-section-heading>
            <x-enquiry-link form="Start your journey" class="order-last inline-flex min-h-[52px] shrink-0 items-center gap-3 bg-cta-dark px-5 text-lg font-medium hover:bg-cta lg:order-none lg:px-10">
                {{ $content['button'] }} <x-icon name="arrow-right" class="size-4" />
            </x-enquiry-link>
        </div>
        <p class="mt-5 max-w-[700px] text-center font-tight text-lg leading-[27px] max-lg:mx-auto lg:px-2.5 lg:text-left">{{ $content['text'] }}</p>

        <div class="mt-8 grid gap-5 lg:mt-12 lg:grid-cols-[625px_1fr]">
            <x-media :media="$images[$content['image']] ?? null" sizes="(min-width: 1024px) 625px, 100vw" class="h-[300px] w-full object-cover sm:h-[420px] lg:h-[627px]" />
            <ul class="grid gap-5 sm:grid-cols-2">
                @foreach ($content['items'] as $item)
                    <li class="border border-brand/10 bg-brand-card p-5 text-center">
                        <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-bright">
                            <x-icon :name="$item['icon']" class="size-9" />
                        </span>
                        <h3 class="mt-5 text-xl font-bold leading-5 tracking-[1px]">{{ $item['title'] }}</h3>
                        <p class="mt-5 font-tight text-base font-light leading-6 text-white/80">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

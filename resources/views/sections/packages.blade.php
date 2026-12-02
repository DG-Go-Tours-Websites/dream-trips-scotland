<section aria-labelledby="packages-heading">
    <div class="bg-wash pt-14 lg:pt-[90px]">
        <div class="container-site">
            <x-section-heading id="packages-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" />
        </div>
    </div>

    @foreach ($tourTypes->filter(fn ($t) => $t->packages->isNotEmpty())->values() as $i => $type)
        @php $tinted = $type->slug === 'private-escorted'; @endphp
        <div @class(['py-10 lg:pb-16 lg:pt-[90px]', 'bg-white' => $tinted, 'bg-wash' => ! $tinted])>
            <div class="mx-auto max-w-site">
                <div class="flex flex-col items-center gap-4 px-[15px] text-center lg:flex-row lg:justify-between lg:px-2.5 lg:text-left">
                    <div>
                        <h3 class="text-[28px] font-bold leading-[30px] tracking-[1.4px] text-ink lg:text-4xl lg:leading-[45px] lg:tracking-[1.8px]">
                            <img src="{{ asset('images/saltire-flag.svg') }}" alt="" width="26" height="18" class="mr-1 inline-block align-baseline" loading="lazy">
                            {{ $type->packages_heading }}
                        </h3>
                        <p class="mt-4 max-w-[823px] text-lg leading-[27px] lg:mt-5">{{ $type->packages_intro }}</p>
                    </div>
                    <a href="/{{ $type->slug }}" class="hidden min-h-[52px] shrink-0 items-center gap-2 bg-cta px-10 text-lg font-medium text-white hover:bg-cta-hover lg:inline-flex">
                        {{ $content['more'] }}<span class="sr-only">: {{ $type->name }}</span> <x-icon name="arrow-right" class="size-4" />
                    </a>
                </div>
                <x-carousel class="mt-6" :label="$type->packages_heading" :autoplay="5000" track="gap-5 px-[25px] scroll-px-[25px] pb-6 lg:px-2.5 lg:scroll-px-2.5">
                    @foreach ($type->packages as $package)
                        <li class="w-[calc(100vw-70px)] max-w-[420px] lg:w-[calc((100%-40px)/3)] lg:max-w-none">
                            <x-package-card :package="$package" :variant="$tinted ? 'tinted' : 'plain'" />
                        </li>
                    @endforeach
                </x-carousel>
                <p class="mt-4 text-center lg:hidden">
                    <a href="/{{ $type->slug }}" class="inline-flex min-h-11 items-center gap-2 text-base font-medium text-brand-dark underline">{{ $content['more'] }}<span class="sr-only">: {{ $type->name }}</span></a>
                </p>
            </div>
        </div>
    @endforeach
</section>

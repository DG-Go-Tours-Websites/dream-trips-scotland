<section aria-labelledby="packages-heading">
    <div class="bg-wash pt-14 max-md:pt-0 lg:pt-[90px]">
        <div class="container-site">
            <x-section-heading id="packages-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" class="max-md:sr-only" />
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
                {{-- On a phone every type is a list of 4 cards a page with a counter and page buttons. Large screens keep the carousel. --}}
                <div x-data="packagePager({ total: {{ $type->packages->count() }}, size: 4 })">
                    <p x-ref="top" class="js-only mt-6 scroll-mt-28 px-[25px] text-left font-ui text-sm font-medium text-ink lg:hidden" aria-live="polite" x-cloak>
                        Showing <span x-text="from"></span>–<span x-text="to"></span> of <span x-text="total"></span> <span x-text="total === 1 ? 'Package' : 'Packages'"></span>
                    </p>
                    <x-carousel class="mt-6" :label="$type->packages_heading" :autoplay="5000"
                                track="gap-5 px-[25px] scroll-px-[25px] pb-6 lg:px-2.5 lg:scroll-px-2.5 max-lg:flex-col max-lg:items-center max-lg:overflow-visible">
                        @foreach ($type->packages as $package)
                            <li class="w-[calc(100vw-70px)] max-w-[420px] lg:w-[calc((100%-40px)/3)] lg:max-w-none max-lg:w-full"
                                :class="Math.floor({{ $loop->index }} / size) === pageIndex ? '' : 'max-lg:hidden'">
                                <x-package-card :package="$package" :variant="$tinted ? 'tinted' : 'plain'" />
                            </li>
                        @endforeach
                    </x-carousel>
                    <nav class="js-only -mt-2 mb-2 flex items-center justify-center gap-1 px-[25px] lg:hidden" aria-label="{{ $type->packages_heading }} pages" x-show="pageCount > 1" x-cloak>
                        <button type="button" class="flex size-11 items-center justify-center text-brand-bright" @click="goTo(pageIndex - 1)" :disabled="pageIndex === 0">
                            <x-icon name="chevron-left" class="size-5" /><span class="sr-only">Previous page</span>
                        </button>
                        <template x-for="n in pageCount" :key="n">
                            <button type="button" class="flex size-11 items-center justify-center font-ui text-sm font-medium" :aria-label="`Page ${n}`" :aria-current="pageIndex === n - 1 ? 'page' : null" @click="goTo(n - 1)">
                                <span class="flex size-8 items-center justify-center" :class="pageIndex === n - 1 ? 'bg-brand-bright text-white' : 'text-heading'" x-text="n"></span>
                            </button>
                        </template>
                        <button type="button" class="flex size-11 items-center justify-center text-brand-bright" @click="goTo(pageIndex + 1)" :disabled="pageIndex === pageCount - 1">
                            <x-icon name="chevron-right" class="size-5" /><span class="sr-only">Next page</span>
                        </button>
                    </nav>
                </div>
                <p class="mt-4 text-center lg:hidden">
                    <a href="/{{ $type->slug }}" class="inline-flex min-h-11 items-center gap-2 text-base font-medium text-brand-dark underline">{{ $content['more'] }}<span class="sr-only">: {{ $type->name }}</span></a>
                </p>
            </div>
        </div>
    @endforeach
</section>

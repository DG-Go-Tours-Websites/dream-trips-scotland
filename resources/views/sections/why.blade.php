@php $sgt = ($content['fit'] ?? null) === 'sgt'; @endphp
<section @class(['pattern-lattice bg-brand-deep py-14 text-white lg:py-[90px]', 'lg:min-h-[1088px]' => $sgt]) aria-labelledby="why-heading">
    <div @class(['container-site', 'max-md:!px-[25px]' => $sgt])>
        <div @class(['flex flex-col items-center gap-6 lg:flex-row lg:items-center lg:justify-between lg:px-2.5', 'lg:mx-auto lg:max-w-[1310px] lg:px-0' => $sgt])>
            <div>
            <x-section-heading id="why-heading" align="left" light :size="$sgt ? 'why' : null" :eyebrow="$content['eyebrow']" :heading="$content['heading']" class="{{ $sgt ? 'max-w-[732px] max-md:px-2.5' : 'max-w-[700px]' }} [&_p.mt-5]:font-tight">
            </x-section-heading>
            @if ($sgt)<p class="mt-5 max-w-[700px] text-center font-sans text-lg leading-[30.6px] max-lg:mx-auto lg:text-left">{{ $content['text'] }}</p>@endif
            </div>
            <x-enquiry-link form="Start your journey" class="order-last inline-flex {{ $sgt ? 'leading-[18px] md:leading-7' : 'max-lg:hidden' }} min-h-[52px] shrink-0 items-center gap-3 bg-cta-dark px-5 text-lg font-medium hover:bg-cta lg:order-none lg:px-10">
                {{ $content['button'] }} <x-icon name="arrow-right" class="size-4" />
            </x-enquiry-link>
        </div>
        <p class="mt-5 {{ $sgt ? 'hidden' : 'max-w-[700px]' }} text-center max-lg:hidden font-tight text-lg leading-[27px] max-lg:mx-auto lg:px-2.5 lg:text-left">{{ $content['text'] }}</p>

        <div @class(['mt-8 grid gap-5 lg:mt-12', 'lg:grid-cols-[625px_1fr]' => ! $sgt, 'lg:mx-auto lg:mt-[66px] lg:max-w-[1310px] lg:grid-cols-[650px_640px] lg:gap-5' => $sgt])>
            {{-- Side by side (lg), the picture is as tall as the four boxes beside it: the box stretches to the row and the photo fills it, cropped not stretched. --}}
            <div @class(['relative h-[200px] sm:h-[420px]', 'hidden sm:block' => ! $sgt, 'lg:h-auto' => ! $sgt, 'lg:h-[544px]' => $sgt])>
                <x-media :media="$images[$content['image']] ?? null" sizes="(min-width: 1024px) 625px, 100vw" class="absolute inset-0 size-full object-cover" />
            </div>
            {{-- A swipeable row on phones (the next box peeks in from the right); two columns from sm up. --}}
            @if ($sgt)
            <ul class="grid min-w-0 gap-5 sm:grid-cols-2" aria-label="Why choose us">
                @foreach ($content['items'] as $item)
                    <li class="border border-brand/10 bg-brand-card p-5 text-center lg:min-h-[262px]">
                        <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-bright">
                            <x-icon :name="$item['icon']" class="size-9" />
                        </span>
                        <h3 @class(['mt-5 font-bold', 'text-xl leading-5 tracking-[1px]' => ! $sgt, 'text-[18px] font-semibold leading-[18px] tracking-[0.9px]' => $sgt])>{{ $item['title'] }}</h3>
                        <p class="mt-5 font-sans text-[17px] font-normal leading-[25.5px] text-white">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
            @else
            <x-carousel class="min-w-0" light label="Why choose us" track="{{ $sgt ? 'grid grid-cols-1 gap-5 overflow-visible sm:grid-cols-2' : 'gap-2.5 sm:grid sm:grid-cols-2 sm:gap-5' }}">
                @foreach ($content['items'] as $item)
                    <li @class(['w-[calc(100%-35px)] border border-brand/10 bg-brand-card p-5 text-center sm:w-auto', 'lg:min-h-[262px]' => $sgt])>
                        <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-bright">
                            <x-icon :name="$item['icon']" class="size-9" />
                        </span>
                        <h3 @class(['mt-5 font-bold', 'text-xl leading-5 tracking-[1px]' => ! $sgt, 'text-[18px] font-semibold leading-[18px] tracking-[0.9px]' => $sgt])>{{ $item['title'] }}</h3>
                        <p class="mt-5 font-tight text-base font-light leading-6 text-white/80">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </x-carousel>
            @endif
        </div>
    </div>
</section>

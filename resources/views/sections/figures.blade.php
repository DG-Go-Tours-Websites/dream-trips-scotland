{{-- A row of figures with an icon and caption each (Small Group Tours): pale strip, 126px tall, 20px figures.
     A slider with dashes on phones (one figure at a time) and tablets (two), a plain row of four from 1024px. --}}
<section @class(['bg-[#f0f3f7]', 'max-md:hidden' => ! empty($content['hide_on_mobile'])]) aria-label="Our figures">
    <x-carousel label="Our figures" dot="w-10" track="lg:grid lg:grid-cols-4 lg:overflow-visible" class="mx-auto max-w-[1330px] px-5 pb-1 pt-[30px] lg:flex lg:min-h-[126px] lg:items-center lg:px-0 lg:py-0 [&>ul]:lg:w-full">
        @foreach ($content['items'] as $item)
            <li class="flex w-full shrink-0 items-start justify-center gap-[9px] px-2 md:w-1/2 md:odd:border-r md:border-heading/15 lg:w-auto lg:items-center lg:border-r lg:last:border-r-0">
                @if (! empty($item['icon']))
                    <span class="flex size-[55px] shrink-0 items-start justify-center pt-1 text-[#0973bd] lg:pt-0"><x-icons.stat :name="$item['icon']" class="size-[35px]" /></span>
                @endif
                <p class="flex flex-col-reverse">
                    <span class="text-sm leading-[16.8px] text-muted">{{ $item['label'] }}</span>
                    <span class="font-display text-[20px] font-semibold leading-6 tracking-[1px] text-[#01406d]">{{ $item['value'] }}</span>
                </p>
            </li>
        @endforeach
    </x-carousel>
</section>

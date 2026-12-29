{{-- "tone" => "dark" (Luxury Tours): three promises on a navy band, a gold line icon, a serif title and one line each, split by thin dividers. --}}
@if (($content['tone'] ?? null) === 'dark')
<section @class(['bg-[#003560] py-[25.5px] text-white', 'max-md:hidden' => ! empty($content['hide_on_mobile'])]) aria-label="{{ $content['label'] ?? 'Why travel with us' }}">
    <x-carousel label="{{ $content['label'] ?? 'Why travel with us' }}" dot="w-10" track="lg:grid lg:grid-cols-3 lg:overflow-visible" class="mx-auto max-w-[1330px] px-5 lg:px-0 [&>ul]:lg:w-full">
        @foreach ($content['items'] as $item)
            <li @class(['flex w-full shrink-0 items-center justify-center gap-[9px] px-2 md:w-1/2 lg:h-[75px] lg:w-auto lg:px-0', 'lg:border-r lg:border-white/30' => ! $loop->last])>
                <span class="flex size-[55px] shrink-0 items-center justify-center text-[#c8a97e]"><x-icon :name="$item['icon']" class="size-[35px] stroke-[1.2]" /></span>
                <div>
                    <h2 class="font-display text-xl font-semibold leading-6 text-white">{{ $item['title'] }}</h2>
                    <p class="mt-1 text-sm leading-[16.8px] text-white">{{ $item['text'] }}</p>
                </div>
            </li>
        @endforeach
    </x-carousel>
</section>
@else
{{-- Four short promises with a blue icon square, a title and one line each (Escorted Tours): a pale strip under the opening.
     A slider with dashes on phones (one at a time) and tablets (two), a row of four with dividers from 1024px. --}}
<section @class(['bg-[#f0f3f7]', 'max-md:hidden' => ! empty($content['hide_on_mobile'])]) aria-label="{{ $content['label'] ?? 'Why travel with us' }}">
    <x-carousel label="{{ $content['label'] ?? 'Why travel with us' }}" dot="w-10" track="lg:justify-between lg:overflow-visible" class="mx-auto max-w-[1330px] px-5 pb-1 pt-[30px] lg:flex lg:min-h-[141px] lg:items-center lg:px-2.5 lg:py-0 [&>ul]:lg:w-full">
        @foreach ($content['items'] as $item)
            <li class="flex w-full shrink-0 items-start justify-center gap-2.5 px-2 md:w-1/2 lg:w-auto lg:items-center lg:justify-start lg:border-r lg:border-heading/15 lg:px-[25px] lg:first:pl-0 lg:last:border-r-0 lg:last:pr-0">
                <span class="flex size-11 shrink-0 items-center justify-center bg-[#0973bd] text-white"><x-icon :name="$item['icon']" class="size-6" /></span>
                <div>
                    <h2 class="font-display text-xl font-semibold leading-6 tracking-[1px] text-[#01406d]">{{ $item['title'] }}</h2>
                    <p class="mt-1 max-w-[251px] text-sm leading-[16.8px] text-muted">{{ $item['text'] }}</p>
                </div>
            </li>
        @endforeach
    </x-carousel>
</section>
@endif

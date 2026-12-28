@php $sgt = ($content['fit'] ?? null) === 'sgt'; @endphp
<section @class(['bg-white py-14 lg:py-[90px]', 'lg:min-h-[824px]' => $sgt]) aria-labelledby="payments-heading">
    <div class="container-site">
        <x-section-heading id="payments-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" semibold :size="$sgt ? 'b' : null" :intro="$sgt ? 'max-w-[360px] md:max-w-[532px] lg:max-w-[1003px]' : 'max-w-[870px]'" class="{{ $sgt ? 'max-md:px-2.5' : 'max-md:[&>p.mt-5]:hidden' }}" />
        <div class="mt-10 lg:mt-12">
            <x-carousel label="Payment options" track="gap-4 lg:gap-[30px]">
                @foreach ($content['items'] as $item)
                    <li @class(['w-[calc(100%-41px)] border border-brand/10 bg-[#9bbed9]/10 p-5 text-center sm:w-[calc((100%-16px)/2)] lg:w-[calc((100%-90px)/4)]', 'max-md:px-5 max-md:pb-10 max-md:pt-[34px]' => $sgt])>
                        <span @class(['mx-auto flex items-center justify-center rounded-full bg-brand-deep text-white', 'size-[70px]' => ! $sgt, 'size-[60px] md:size-[70px]' => $sgt])>
                            <x-icon :name="$item['icon']" class="size-8" />
                        </span>
                        {{-- Narrow, two-line-high title box so the text under every card starts at the same height. --}}
                        <h3 @class(['mx-auto min-h-10 max-w-[200px] font-bold text-ink', 'mt-5' => ! $sgt, 'mt-[38px] md:mt-5' => $sgt, 'text-xl leading-5 tracking-[1px]' => ! $sgt, 'text-[18px] leading-[18px] tracking-[0.9px]' => $sgt])>{{ $item['title'] }}</h3>
                        <p @class(['text-black/75', 'text-base md:text-[17px]' => $sgt && $loop->last, 'text-[17px]' => ! $sgt || ! $loop->last, 'mt-5' => ! $sgt, 'mt-9 md:mt-5' => $sgt, 'leading-[25.5px]' => ! $sgt, 'leading-[27.2px] md:leading-[28.9px]' => $sgt && $loop->last, 'leading-[28.9px]' => $sgt && ! $loop->last])>{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </x-carousel>
        </div>
        <p class="mt-8 text-center">
            <x-enquiry-link form="Exclusive deal" class="inline-flex min-h-[50px] items-center bg-cta px-5 text-lg font-medium leading-[18px] text-white hover:bg-cta-hover sm:px-10 md:leading-7">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

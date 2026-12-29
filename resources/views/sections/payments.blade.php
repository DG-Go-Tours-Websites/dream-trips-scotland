{{-- "tone" => "lux" (Luxury Tours): navy boxes with a gold icon circle and white text, three across, and no button. --}}
@php $sgt = in_array($content['fit'] ?? null, ['sgt', 'esc'], true); $esc = ($content['fit'] ?? null) === 'esc'; $lux = ($content['tone'] ?? null) === 'lux'; @endphp
<section @class(['bg-white py-14 lg:py-[90px]', 'lg:min-h-[var(--sec-h,824px)]' => $sgt && ! $esc, 'lg:min-h-[var(--sec-h,761px)]' => $esc && ! $lux, 'lg:!min-h-[759px]' => $lux]) @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="payments-heading">
    <div class="container-site">
        <x-section-heading id="payments-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" semibold :size="$sgt ? 'b' : null" :intro="$sgt ? 'max-w-[360px] md:max-w-[532px] lg:max-w-[1003px]' : 'max-w-[870px]'" class="{{ $sgt ? 'max-md:px-2.5' : 'max-md:[&>p.mt-5]:hidden' }}" />
        <div class="mt-10 lg:mt-12">
            <x-carousel label="Payment options" track="gap-4 {{ $lux ? 'lg:gap-2.5' : 'lg:gap-[30px]' }}" class="{{ $lux ? 'lg:mx-auto lg:max-w-[1330px]' : '' }}">
                @foreach ($content['items'] as $item)
                    <li @class(['w-[calc(100%-41px)] border p-5 text-center sm:w-[calc((100%-16px)/2)]', 'border-brand/10 bg-[#9bbed9]/10 lg:w-[calc((100%-90px)/4)]' => ! $lux, 'border-brand/10 bg-[#003560] text-white lg:min-h-[334px] lg:w-[calc((100%-20px)/3)] lg:p-10' => $lux, 'max-md:px-5 max-md:pb-10 max-md:pt-[34px]' => $sgt])>
                        <span @class(['mx-auto flex items-center justify-center rounded-full text-white', 'bg-brand-deep' => ! $lux, 'bg-[#c8a97e]' => $lux, 'size-[70px]' => ! $sgt, 'size-[60px] md:size-[70px]' => $sgt])>
                            <x-icon :name="$item['icon']" class="size-8" />
                        </span>
                        {{-- Narrow, two-line-high title box so the text under every card starts at the same height. --}}
                        <h3 @class(['mx-auto min-h-10 max-w-[200px] font-bold text-ink' => ! $lux, 'font-medium text-white' => $lux, '!min-h-0 !max-w-none' => $esc, 'mt-5' => ! $sgt, 'mt-[38px] md:mt-5' => $sgt, 'text-xl leading-5 tracking-[1px]' => ! $sgt, 'text-[18px] leading-[18px] tracking-[0.9px]' => $sgt && ! $lux, 'text-[22px] leading-[22px]' => $lux])>{{ $item['title'] }}</h3>
                        <p @class(['text-black/75' => ! $lux, 'text-white' => $lux, 'text-base md:text-[17px]' => $sgt && ! $esc && $loop->last, 'text-[17px]' => ! $sgt || $esc || ! $loop->last, 'mt-5' => ! $sgt, 'mt-9 md:mt-5' => $sgt, 'leading-[25.5px]' => ! $sgt || $esc, 'leading-[27.2px] md:leading-[28.9px]' => $sgt && ! $esc && $loop->last, 'leading-[28.9px]' => $sgt && ! $esc && ! $loop->last])>{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </x-carousel>
        </div>
        @if (! empty($content['button']))
        <p class="mt-8 text-center">
            <x-enquiry-link form="Exclusive deal" class="inline-flex min-h-[50px] items-center bg-cta px-5 text-lg font-medium leading-[18px] text-white hover:bg-cta-hover sm:px-10 md:leading-7">{{ $content['button'] }}</x-enquiry-link>
        </p>
        @endif
    </div>
</section>

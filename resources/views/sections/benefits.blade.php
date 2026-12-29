{{-- "Travelling with us" beside "doing it yourself": two halves 720 wide, no gap (Small Group Tours). --}}
@php $id = \Illuminate\Support\Str::slug($content['heading']); $us = $content['us']; $diy = $content['diy']; $esc = ($content['fit'] ?? null) === 'esc'; $lux = ($content['tone'] ?? null) === 'lux'; $tight = $lux || ! empty($content['tight']); @endphp
<section class="bg-white" aria-labelledby="{{ $id }}">
    <div @class(['px-[15px] pb-[50px] pt-[90px] md:px-5', 'lg:min-h-[358px]' => ! $lux, 'lg:min-h-[391px] lg:!pt-[97px]' => $lux])>
        <x-section-heading :id="$id" size="a" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text'] ?? null" intro="max-w-[340px] md:max-w-[608px] {{ $lux ? 'lg:max-w-[600px]' : 'lg:max-w-[1079px]' }} {{ ! empty($content['hide_text_on_mobile']) ? 'max-md:hidden' : '' }}" class="max-md:px-2.5" />
    </div>
    <div class="grid lg:grid-cols-2">
        <div class="relative isolate flex flex-col overflow-hidden px-5 py-[60px] text-white md:px-[110px] {{ $lux ? 'lg:min-h-[631px]' : 'lg:min-h-[629px]' }} lg:px-[60px]">
            <x-media :media="$images[$us['image'] ?? 0] ?? null" alt="" sizes="50vw" class="absolute inset-0 -z-20 size-full object-cover" />
            <div class="absolute inset-0 -z-10 bg-brand-deep/85"></div>
            <p class="inline-flex w-fit items-center gap-2 {{ $esc ? 'font-sans' : 'font-ui' }} text-sm font-semibold leading-[21px] max-lg:self-center"><x-icon name="check" class="size-4 text-[#6ec1e4]" /> {{ $us['badge'] }}</p>
            <h3 class="mt-4 font-display text-[30px] max-lg:text-center font-bold leading-9 tracking-[1.5px]">{{ $us['title'] }}</h3>
            <ul class="mt-6 max-lg:grid max-lg:grid-cols-2 max-lg:gap-4 lg:space-y-3.5">
                @foreach ($us['items'] as $item)
                    <li @class(["flex items-start gap-3 border border-white/25 bg-white/10 py-[9px] max-lg:flex-col max-lg:items-center max-lg:rounded max-lg:p-3 max-lg:text-center", "px-5" => true, "lg:!px-2.5" => $tight])>
                        <span class="mt-1 inline-flex size-[18px] shrink-0 items-center justify-center rounded-[3px] bg-white max-lg:mt-0"><svg viewBox="0 0 12 12" class="size-3 text-[#01406d]" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 6.5l2.5 2.5 4.5-5"/></svg></span>
                        <div class="max-w-[550px]"><p class="font-display text-base font-semibold leading-[19px] tracking-[0.8px] md:text-[18px] md:tracking-[0.9px] md:leading-[21.6px]">{{ $item['title'] }}</p><p class="mt-1 text-sm leading-[16.8px] text-white/90 md:text-[17px] md:leading-[25.5px]">{{ $item['text'] }}</p></div>
                    </li>
                @endforeach
            </ul>
            <x-enquiry-link :form="$us['button']" class="mt-9 inline-flex min-h-[48px] w-full items-center justify-center gap-2 bg-[#c94b47] px-6 font-sans text-sm font-bold uppercase leading-[14px] tracking-[1.68px] text-white hover:bg-cta-hover">{{ $us['button'] }} <x-icon name="arrow-right" class="size-4" /></x-enquiry-link>
        </div>
        <div class="relative isolate flex flex-col overflow-hidden {{ $lux ? 'bg-[#faf6ef]' : 'bg-pale' }} px-5 py-[60px] md:px-[110px] {{ $lux ? 'lg:min-h-[631px]' : 'lg:min-h-[629px]' }} lg:px-[60px]">
            <x-media :media="$images[$diy['image'] ?? 0] ?? null" alt="" sizes="50vw" class="absolute inset-0 -z-10 size-full object-cover opacity-20" />
            <p class="inline-flex w-fit items-center gap-2 {{ $esc ? 'font-sans' : 'font-ui' }} text-sm font-semibold leading-[21px] text-heading max-lg:self-center"><x-icon name="x-circle" class="size-4 text-[#cc3366]" /> {{ $diy['badge'] }}</p>
            <h3 class="mt-4 font-display text-[30px] max-lg:text-center font-semibold leading-9 tracking-[1.5px] text-heading">{{ $diy['title'] }}</h3>
            <ul class="mt-6 max-lg:grid max-lg:grid-cols-2 max-lg:gap-4 lg:space-y-3.5">
                @foreach ($diy['items'] as $item)
                    <li @class(["flex items-start gap-3 bg-white py-[9px] max-lg:flex-col max-lg:items-center max-lg:border max-lg:border-heading/15 max-lg:p-4 max-lg:text-center", "px-5" => true, "lg:!px-2.5" => $tight])>
                        <span class="mt-1 inline-flex size-[18px] shrink-0 items-center justify-center rounded-[3px] bg-cta max-lg:mt-0"><svg viewBox="0 0 12 12" class="size-3 text-white" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3l6 6M9 3l-6 6"/></svg></span>
                        <div class="max-w-[550px]"><p class="font-display text-base font-semibold leading-[19px] tracking-[0.8px] md:text-[18px] md:tracking-[0.9px] text-heading md:leading-[21.6px]">{{ $item['title'] }}</p><p class="mt-1 text-sm leading-[16.8px] text-ink/80 md:text-[17px] md:leading-[25.5px]">{{ $item['text'] }}</p></div>
                    </li>
                @endforeach
            </ul>
            <x-enquiry-link :form="$diy['button']" class="mt-9 inline-flex min-h-[45px] w-full items-center justify-center gap-2 bg-[#05588f] px-6 font-sans text-sm font-bold uppercase leading-[14px] tracking-[1.68px] text-white hover:bg-brand-dark">{{ $diy['button'] }} <x-icon name="arrow-right" class="size-4" /></x-enquiry-link>
        </div>
    </div>
</section>

{{-- Blue "plan your own tour" band. "fit" => "sgt" uses the sizes of the old Small Group Tours page. --}}
{{-- "tone" => "lux" (Luxury Tours): a navy-to-blue gradient instead of flat blue; "glow" => "red" adds a red corner (the closing band);
     a trust item with no icon is plain capitals text split by thin dividers; "heading_id" keeps two bands on one page apart. --}}
@php
    $sgt = in_array($content['fit'] ?? null, ['sgt', 'esc'], true);
    $esc = ($content['fit'] ?? null) === 'esc';
    $lux = ($content['tone'] ?? null) === 'lux';
    $hid = $content['heading_id'] ?? 'custom-heading';
    $plain = ! isset($content['trust'][0]['icon']);
    // "one_line_on_phone": the plain reassurances stay on one line below 768px (the type size follows the screen width so they always fit).
    $oneLine = $plain && ! empty($content['one_line_on_phone']);
@endphp
<section @class(['pattern-lattice text-center text-white', 'bg-brand-deep' => ! $lux, 'bg-[linear-gradient(135deg,#002a4d_0%,#003560_55%,#074d80_100%)]' => $lux && ($content['glow'] ?? null) !== 'red', 'bg-[radial-gradient(ellipse_at_100%_100%,rgba(122,24,16,0.95)_0%,rgba(122,24,16,0)_45%),linear-gradient(135deg,#002a4d_0%,#003560_70%,#05406b_100%)]' => $lux && ($content['glow'] ?? null) === 'red', 'py-14 lg:py-[90px]' => ! $sgt, 'flex min-h-[564px] items-center py-[90px] max-md:px-[15px] max-md:pb-10 md:min-h-[648px] lg:min-h-[var(--sec-h,564px)]' => $sgt, 'max-md:!px-0' => $esc, 'lg:!min-h-[var(--sec-h,479px)]' => $lux]) @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="{{ $hid }}">
    <div @class(['container-site', 'w-full' => $sgt])>
        <x-section-heading :id="$hid" light :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" :semibold="! $esc" :size="$esc ? 'pk' : ($sgt ? 'b' : null)" :intro="$sgt ? 'max-w-[340px] md:max-w-[480px] lg:max-w-[786px]' : 'max-w-[760px]'" class="{{ $sgt ? 'max-md:px-2.5' : '' }}" />
        <ul @class(['mt-7 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs lg:text-sm', 'mx-auto max-w-[300px] gap-y-1.5 font-tight text-[10px] leading-[15px] md:max-w-none md:font-sans md:text-xs md:leading-normal lg:text-sm' => $sgt, 'md:!font-tight md:!text-xs md:!leading-[18px]' => $esc, '!gap-x-0 !text-[11px] uppercase !leading-[16.5px] text-[#b6b6b6] !font-tight' => $plain, 'max-md:!max-w-none max-md:flex-nowrap max-md:whitespace-nowrap max-md:!text-[clamp(7px,2.1vw,11px)]' => $oneLine])>
            @foreach ($content['trust'] as $item)
                <li @class(['flex items-center gap-2', 'px-3 [&:not(:last-child)]:border-r [&:not(:last-child)]:border-white/25' => $plain, 'max-md:!px-[1.2vw]' => $oneLine])>@if (! $plain)<x-icon :name="$item['icon']" class="size-4" /> @endif{{ $item['text'] }}</li>
            @endforeach
        </ul>
        <p class="mt-8">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center bg-cta px-11 text-sm font-medium leading-[14px] md:leading-7 text-white hover:bg-cta-hover md:px-10 md:text-lg">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

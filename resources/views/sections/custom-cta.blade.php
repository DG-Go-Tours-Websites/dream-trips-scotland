{{-- Blue "plan your own tour" band. "fit" => "sgt" uses the sizes of the old Small Group Tours page. --}}
@php $sgt = ($content['fit'] ?? null) === 'sgt'; @endphp
<section @class(['pattern-lattice bg-brand-deep text-center text-white', 'py-14 lg:py-[90px]' => ! $sgt, 'flex min-h-[564px] items-center py-[90px] max-md:px-[15px] max-md:pb-10 md:min-h-[648px] lg:min-h-[564px]' => $sgt]) aria-labelledby="custom-heading">
    <div @class(['container-site', 'w-full' => $sgt])>
        <x-section-heading id="custom-heading" light :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" semibold :size="$sgt ? 'b' : null" :intro="$sgt ? 'max-w-[340px] md:max-w-[480px] lg:max-w-[786px]' : 'max-w-[760px]'" class="{{ $sgt ? 'max-md:px-2.5' : '' }}" />
        <ul @class(['mt-7 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs lg:text-sm', 'mx-auto max-w-[300px] gap-y-1.5 font-tight text-[10px] leading-[15px] md:max-w-none md:font-sans md:text-xs md:leading-normal lg:text-sm' => $sgt])>
            @foreach ($content['trust'] as $item)
                <li class="flex items-center gap-2"><x-icon :name="$item['icon']" class="size-4" /> {{ $item['text'] }}</li>
            @endforeach
        </ul>
        <p class="mt-8">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center bg-cta px-11 text-sm font-medium leading-[14px] md:leading-7 text-white hover:bg-cta-hover md:px-10 md:text-lg">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

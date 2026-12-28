@php $sgt = ($content['fit'] ?? null) === 'sgt'; @endphp
<section @class(['py-14 lg:py-[90px]', 'bg-pale' => ! $sgt, 'bg-white lg:min-h-[1152px]' => $sgt, 'max-md:hidden' => ! empty($content['hide_on_mobile'])]) aria-labelledby="gallery-heading">
    <div class="container-site">
        <x-section-heading id="gallery-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" :size="$sgt ? 'ga' : null" :intro="$sgt ? 'max-w-[340px] !text-base !leading-[27.2px] md:max-w-[548px] lg:max-w-[910px]' : 'max-w-[870px]'" class="{{ $sgt ? 'max-md:px-2.5' : '' }}" />
        @if ($sgt)
            {{-- Phones: a swipeable row of the six photos, as on the old page. --}}
            <x-carousel class="mt-10 max-md:px-2.5 md:hidden" label="Gallery" track="gap-2.5" dot="w-10">
                @foreach ($content['items'] as $item)
                    @include('sections.gallery-item', ['item' => $item, 'extra' => 'w-full shrink-0 !h-[350px]'])
                @endforeach
            </x-carousel>
        @endif
        {{-- Six-photo mosaic, shown from tablet width up. --}}
        <ul class="mt-12 hidden gap-5 md:grid md:grid-cols-[586fr_317fr_317fr] lg:[&>li]:h-[350px]">
            @foreach (array_slice($content['items'], 0, 3) as $item)
                @include('sections.gallery-item', ['item' => $item])
            @endforeach
        </ul>
        <ul class="mt-5 hidden gap-5 md:grid md:grid-cols-[292fr_292fr_636fr] lg:[&>li]:h-[350px]">
            @foreach (array_slice($content['items'], 3) as $item)
                @include('sections.gallery-item', ['item' => $item])
            @endforeach
        </ul>
    </div>
</section>

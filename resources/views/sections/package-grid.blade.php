{{-- A grid of package cards chosen by tour type and destination (or the featured ones, or a list of package addresses). --}}
@php
    $id = \Illuminate\Support\Str::slug($content['heading']);
    // "fit" => "sgt": white background and the heading scale of the old Small Group Tours page.
    $sgt = in_array($content['fit'] ?? null, ['sgt', 'esc'], true);
    $esc = ($content['fit'] ?? null) === 'esc';
    $lux = ($content['tone'] ?? null) === 'lux'; // Luxury Tours: the section is 1809px tall on the old page
@endphp
<section @class(['py-14 lg:py-[90px]', 'bg-[#f2f2f2]' => ! $sgt, 'bg-white' => $sgt, 'lg:min-h-[1906px]' => $sgt && ! $lux, 'lg:min-h-[1809px]' => $lux]) aria-labelledby="{{ $id }}">
    <div @class(['container-site', 'max-md:!px-[25px]' => $esc])>
        <x-section-heading :id="$id" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text'] ?? null" class="{{ $sgt ? 'max-md:px-2.5' : '' }}" :size="$sgt ? 'pk' : null" :intro="$sgt ? 'max-w-[340px] md:max-w-[608px] lg:max-w-[1041px]' : 'max-w-[870px]'" />

        @if ($packages->isNotEmpty())
            @if (empty($content['featured']) && ! $sgt)
                <p class="mt-10 text-sm text-muted">Showing 1–{{ $packages->count() }} of {{ $packages->count() }} Packages</p>
            @endif
            <ul @class(['grid justify-items-center gap-[30px] sm:grid-cols-2 lg:grid-cols-3', 'mt-4' => ! $sgt, 'mt-10' => $sgt])>
                @foreach ($packages as $package)
                    <li class="w-full max-w-[460px]"><x-package-card :package="$package" heading="h3" :variant="$sgt ? 'tinted' : 'plain'" :md="$sgt" :esc="$esc" :perks="$content['perks'] ?? null" /></li>
                @endforeach
            </ul>
        @elseif (! empty($content['empty']))
            <p class="mx-auto mt-8 max-w-[600px] text-center text-lg">{{ $content['empty'] }}</p>
        @endif

        @if (! empty($content['note']) || ! empty($content['ask']))
            <p class="mt-8 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-center text-[15px]">
                @if (! empty($content['note']))
                    <span @class(['text-[10px] leading-[15px] md:text-[15px] md:leading-normal' => $sgt])>{{ $content['note'] }}</span>
                @endif
                @if (! empty($content['ask']))
                    <x-enquiry-link :form="$content['ask']" class="inline-flex min-h-11 items-center gap-2 font-medium text-cta-dark hover:underline {{ $sgt ? 'font-ui text-[15px] leading-[15px]' : '' }}">
                        {{ $content['ask'] }} <x-icon name="arrow-right" class="size-4" />
                    </x-enquiry-link>
                @endif
            </p>
        @endif

        @if (! empty($content['more']))
            <p class="mt-8 text-center"><x-button href="/packages">{{ $content['more'] }}</x-button></p>
        @endif
    </div>
</section>

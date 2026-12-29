{{-- Centred closing invitation with three reassurances and a button (Small Group Tours). --}}
@php $oneLine = ! empty($content['one_line_on_phone']); $id = \Illuminate\Support\Str::slug($content['heading']); $art = $images[$content['image'] ?? 0] ?? null; $esc = ($content['fit'] ?? null) === 'esc'; @endphp
{{-- The old page lays a pale mountain skyline along the bottom of this section (a contained, bottom-centred picture at 97%). --}}
<section class="relative isolate bg-[rgba(187,216,235,0.27)] py-[90px] text-center before:absolute before:inset-0 before:bg-contain before:bg-[position:50%_100%] before:bg-no-repeat before:opacity-[0.97] before:bg-[image:var(--closing-art)] max-md:px-[15px] lg:min-h-[var(--sec-h,679px)]" style="@if ($art?->url())--closing-art: url('{{ $art->url() }}');@endif @if (! empty($content['min_h']))--sec-h: {{ (int) $content['min_h'] }}px @endif" aria-labelledby="{{ $id }}">
    <div class="relative mx-auto max-w-[1330px] md:px-5">
        <x-section-heading :id="$id" size="cl" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" class="mx-auto max-w-[340px] md:max-w-[452px] {{ ! empty($content['wide']) ? 'lg:max-w-[993px]' : 'lg:max-w-[748px]' }}" />
        @foreach ($content['paragraphs'] ?? [] as $paragraph)
            <p class="mx-auto mt-5 max-w-[340px] text-lg leading-[30.6px] md:max-w-[538px] {{ ! empty($content['wide']) ? 'lg:max-w-[929px] lg:!leading-[27px]' : 'lg:max-w-[890px]' }}">{{ $paragraph }}</p>
        @endforeach
        <ul @class(['mt-6 flex flex-wrap justify-center gap-x-4 gap-y-2 font-tight text-[10px] text-ink md:gap-x-8', 'md:font-ui md:text-sm md:font-medium md:text-brand-dark' => ! $esc, 'md:text-xs md:text-brand-dark' => $esc, 'max-md:flex-nowrap max-md:whitespace-nowrap max-md:!gap-x-[3vw] max-md:!text-[clamp(7px,2.5vw,10px)]' => $oneLine])>
            @foreach ($content['trust'] ?? [] as $point)
                <li @class(['flex items-center gap-2', 'max-md:!gap-[1vw]' => $oneLine])><x-icon :name="['lock', 'check-circle', 'star-outline'][$loop->index] ?? 'check-circle'" class="size-3.5 text-cta md:size-5 md:text-brand" /> {{ $point }}</li>
            @endforeach
        </ul>
        <p class="mt-8">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[52px] items-center bg-cta px-10 {{ $esc ? 'text-base leading-4' : 'text-lg' }} font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

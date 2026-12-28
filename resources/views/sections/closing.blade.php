{{-- Centred closing invitation with three reassurances and a button (Small Group Tours). --}}
@php $id = \Illuminate\Support\Str::slug($content['heading']); $art = $images[$content['image'] ?? 0] ?? null; @endphp
{{-- The old page lays a pale mountain skyline along the bottom of this section (a contained, bottom-centred picture at 97%). --}}
<section class="relative isolate bg-[rgba(187,216,235,0.27)] py-[90px] text-center before:absolute before:inset-0 before:bg-contain before:bg-[position:50%_100%] before:bg-no-repeat before:opacity-[0.97] before:bg-[image:var(--closing-art)] max-md:px-[15px] lg:min-h-[679px]" @if ($art?->url()) style="--closing-art: url('{{ $art->url() }}')" @endif aria-labelledby="{{ $id }}">
    <div class="relative mx-auto max-w-[1330px] md:px-5">
        <x-section-heading :id="$id" size="cl" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" class="mx-auto max-w-[340px] md:max-w-[452px] lg:max-w-[748px]" />
        @foreach ($content['paragraphs'] ?? [] as $paragraph)
            <p class="mx-auto mt-5 max-w-[340px] text-lg leading-[30.6px] md:max-w-[538px] lg:max-w-[890px]">{{ $paragraph }}</p>
        @endforeach
        <ul class="mt-6 flex flex-wrap justify-center gap-x-4 gap-y-2 font-tight text-[10px] text-ink md:gap-x-8 md:font-ui md:text-sm md:font-medium md:text-brand-dark">
            @foreach ($content['trust'] ?? [] as $point)
                <li class="flex items-center gap-2"><x-icon :name="['lock', 'check-circle', 'star-outline'][$loop->index] ?? 'check-circle'" class="size-3.5 text-cta md:size-5 md:text-brand" /> {{ $point }}</li>
            @endforeach
        </ul>
        <p class="mt-8">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[52px] items-center bg-cta px-10 text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

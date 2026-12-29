{{-- "How to book" steps as numbered cards: a swipeable row on phones (the next card peeks in 25px), three columns from 768px. --}}
@php $esc = ($content['fit'] ?? null) === 'esc'; @endphp
<section @class(['py-14 lg:py-[90px]', 'bg-pale' => ($content['tone'] ?? 'pale') === 'pale', 'bg-white' => ($content['tone'] ?? 'pale') === 'white']) aria-labelledby="steps-heading">
    <div class="container-site text-center {{ $esc ? 'lg:!max-w-[1300px]' : '' }}">
        <x-section-heading id="steps-heading" :size="$esc ? 'a' : null" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text']" class="[&>p]:max-w-[560px] {{ $esc ? '[&>p]:!max-w-[960px] max-md:[&_h2]:!leading-[39.6px]' : '' }}" />
        <x-carousel class="mt-10 lg:mt-14" label="How to book" track="gap-2.5 md:grid md:grid-cols-3 md:gap-5 lg:gap-[30px]">
                @foreach ($content['items'] as $item)
                    {{-- Same card at every width; on phones the row scrolls and the next card shows 25px at the right edge. --}}
                    <li class="{{ $esc ? 'lg:!min-h-[310px] lg:!pt-[85px]' : '' }} pattern-lattice relative flex min-h-[360px] w-[calc(100%-35px)] flex-col items-center overflow-hidden bg-brand-deep px-8 pb-10 pt-[100px] text-center text-white sm:w-[calc((100%-10px)/2)] md:w-auto">
                        <span class="{{ $esc ? 'lg:!size-[75px] lg:!pl-[22px] lg:!pt-[10px] lg:!text-[38px]' : '' }} absolute left-0 top-0 flex size-[100px] items-start justify-start rounded-br-full bg-white pl-8 pt-3.5 font-ui text-5xl font-bold leading-[1.1] text-brand-deep">{{ $loop->iteration }}</span>
                        <x-icon :name="$item['icon']" stroke-width="0.9" class="size-[66px] {{ $esc ? 'lg:!size-[48px]' : '' }}" />
                        <h3 @class(['mt-6 font-bold', 'font-ui text-[22px] leading-7 tracking-[1px]' => ! $esc, 'font-display text-[18px] leading-[18px] tracking-[0.9px]' => $esc])>{{ $item['title'] }}</h3>
                        <p @class(['mt-4 text-white/90', 'text-lg font-light leading-[27px]' => ! $esc, 'text-[17px] leading-[25.5px]' => $esc])>{{ $item['text'] }}</p>
                    </li>
                @endforeach
        </x-carousel>
        <p class="mt-10">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center bg-cta px-8 text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

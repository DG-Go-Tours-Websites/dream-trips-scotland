{{-- "How to book" steps as numbered cards: a swipeable row on phones (the next card peeks in 25px), three columns from 768px. --}}
<section class="bg-pale py-14 lg:py-[90px]" aria-labelledby="steps-heading">
    <div class="container-site text-center">
        <x-section-heading id="steps-heading" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text']" class="[&>p]:max-w-[560px]" />
        <x-carousel class="mt-10 lg:mt-14" label="How to book" track="gap-2.5 md:grid md:grid-cols-3 md:gap-5 lg:gap-[30px]">
                @foreach ($content['items'] as $item)
                    {{-- Same card at every width; on phones the row scrolls and the next card shows 25px at the right edge. --}}
                    <li class="pattern-lattice relative flex min-h-[360px] w-[calc(100%-35px)] flex-col items-center overflow-hidden bg-brand-deep px-8 pb-10 pt-[100px] text-center text-white sm:w-[calc((100%-10px)/2)] md:w-auto">
                        <span class="absolute left-0 top-0 flex size-[100px] items-start justify-start rounded-br-full bg-white pl-8 pt-3.5 font-ui text-5xl font-bold leading-[1.1] text-brand-deep">{{ $loop->iteration }}</span>
                        <x-icon :name="$item['icon']" stroke-width="0.9" class="size-[66px]" />
                        <h3 class="mt-6 font-ui text-[22px] font-bold leading-7 tracking-[1px]">{{ $item['title'] }}</h3>
                        <p class="mt-4 text-lg font-light leading-[27px] text-white/90">{{ $item['text'] }}</p>
                    </li>
                @endforeach
        </x-carousel>
        <p class="mt-10">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center bg-cta px-8 text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

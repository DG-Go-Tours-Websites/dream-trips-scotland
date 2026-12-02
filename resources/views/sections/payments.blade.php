<section class="bg-white py-14 lg:py-[90px]" aria-labelledby="payments-heading">
    <div class="container-site">
        <x-section-heading id="payments-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" />
        <div class="mt-10 lg:mt-12">
            <x-carousel label="Payment options" track="gap-4 lg:gap-[30px]">
                @foreach ($content['items'] as $item)
                    <li class="w-[calc(100%-41px)] border border-brand/10 bg-[#9bbed9]/10 p-5 text-center sm:w-[calc((100%-16px)/2)] lg:w-[calc((100%-90px)/4)]">
                        <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-deep text-white">
                            <x-icon :name="$item['icon']" class="size-8" />
                        </span>
                        {{-- Narrow, two-line-high title box so the text under every card starts at the same height. --}}
                        <h3 class="mx-auto mt-5 min-h-10 max-w-[200px] text-xl font-bold leading-5 tracking-[1px] text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-5 text-[17px] leading-[25.5px] text-black/75">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </x-carousel>
        </div>
        <p class="mt-8 text-center">
            <x-enquiry-link form="Exclusive deal" class="inline-flex min-h-[50px] items-center bg-cta px-5 text-lg font-medium text-white hover:bg-cta-hover sm:px-10">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

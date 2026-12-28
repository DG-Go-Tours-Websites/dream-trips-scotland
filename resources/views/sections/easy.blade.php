<section class="bg-white py-14 lg:py-[90px]" aria-labelledby="easy-heading">
    <div class="container-site">
        <x-section-heading id="easy-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" class="[&>p]:max-w-[960px] max-md:[&>p.mt-5]:hidden" />
        <x-carousel class="mt-10 lg:mt-16" label="Stress-free travel" track="gap-2.5 lg:gap-[30px] lg:px-2.5">
            @foreach ($content['items'] as $item)
                <li class="w-[calc(100%-35px)] border border-brand/10 bg-brand-card p-6 text-center text-white sm:w-[calc((100%-10px)/2)] lg:w-[calc((100%-60px)/3)] lg:p-10">
                    <span class="mx-auto flex size-[68px] items-center justify-center rounded-full bg-brand-bright">
                        <x-icon :name="$item['icon']" class="size-9" />
                    </span>
                    <h3 class="mt-6 text-[22px] font-bold leading-[22px] tracking-[1.1px]">{{ $item['title'] }}</h3>
                    <p class="mt-5 text-lg font-light leading-[27px]">{{ $item['text'] }}</p>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

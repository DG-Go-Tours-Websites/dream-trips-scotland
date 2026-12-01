{{-- Numbered "how to book" steps. --}}
<section class="bg-pale py-14 lg:py-[90px]" aria-labelledby="steps-heading">
    <div class="container-site text-center">
        <x-section-heading id="steps-heading" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text']" class="[&>p]:max-w-[560px]" />
        <ol class="mt-10 grid gap-8 md:grid-cols-3 lg:mt-14">
            @foreach ($content['items'] as $item)
                <li class="relative flex flex-col items-center px-4">
                    <span class="flex size-[90px] items-center justify-center rounded-full bg-brand-deep text-white">
                        <x-icon :name="$item['icon']" class="size-10" />
                    </span>
                    @unless ($loop->last)
                        <span class="absolute right-0 top-8 hidden translate-x-1/2 text-cta md:block"><x-icon name="arrow-right" class="size-8" /></span>
                    @endunless
                    <h3 class="mt-5 text-[22px] font-bold leading-7 text-heading">{{ $item['title'] }}</h3>
                    <p class="mt-3 max-w-[300px] text-lg leading-[27px]">{{ $item['text'] }}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-10">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center bg-cta px-8 text-lg font-medium text-white hover:bg-cta-dark">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

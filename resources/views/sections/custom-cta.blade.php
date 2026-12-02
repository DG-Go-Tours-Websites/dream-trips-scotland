{{-- Blue "plan your own tour" band. --}}
<section class="pattern-lattice bg-brand-deep py-14 text-center text-white lg:py-[90px]" aria-labelledby="custom-heading">
    <div class="container-site">
        <x-section-heading id="custom-heading" light :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" class="[&>p]:max-w-[760px]" />
        <ul class="mt-7 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs lg:text-sm">
            @foreach ($content['trust'] as $item)
                <li class="flex items-center gap-2"><x-icon :name="$item['icon']" class="size-4" /> {{ $item['text'] }}</li>
            @endforeach
        </ul>
        <p class="mt-8">
            <x-enquiry-link :form="$content['button']" class="inline-flex min-h-[50px] items-center bg-cta px-10 text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
        </p>
    </div>
</section>

{{-- Three review cards (437 wide) on a photo, each with a name chip and trip label (Small Group Tours). --}}
@php $id = \Illuminate\Support\Str::slug($content['heading']); @endphp
<section class="relative isolate overflow-hidden bg-deep py-[90px] text-white max-md:px-[35px] lg:min-h-[788px]" aria-labelledby="{{ $id }}">
    <x-media :media="$images[$content['image'] ?? 0] ?? null" alt="" sizes="100vw" class="absolute inset-0 -z-20 size-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-deep/70"></div>
    <div class="mx-auto max-w-[1370px] md:px-5">
        <x-section-heading :id="$id" size="a" semibold light :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" class="mx-auto max-w-[250px] md:max-w-none" />
        @if (! empty($content['rating']))
            <p class="mt-4 flex items-center justify-center gap-2 text-center font-tight text-xs font-light leading-3 md:text-sm md:leading-5"><x-stars class="text-star" /> {{ $content['rating'] }}</p>
        @endif
        <ul class="mx-auto mt-10 grid max-w-[437px] gap-5 md:max-w-none md:grid-cols-3">
            @foreach ($content['items'] as $item)
                <li class="flex flex-col border border-[#1a384d]/30 bg-white p-[10px] text-heading md:p-5">
                    <div class="flex items-center justify-between gap-5">
                        <x-icon name="quote" class="size-14 text-cta md:size-12" />
                        <img src="{{ asset('images/google-g.webp') }}" alt="Google review" width="40" height="40" class="size-10">
                    </div>
                    <blockquote class="mt-8 grow text-lg leading-[27px]"><p>{{ $item['quote'] }}</p></blockquote>
                    <div class="mt-10 border-t border-heading/20 pt-5">
                        <p class="px-2 font-ui text-base font-medium leading-4 md:font-sans md:font-normal md:leading-6">{{ $item['name'] }}</p>
                        <p class="mt-2 px-2 font-tight text-xs font-light leading-[14px] md:mt-0 md:font-ui md:text-sm md:font-normal">{{ $content['label'] }}</p>
                        <x-stars class="mt-[34px] px-2 text-star md:mt-6" />
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

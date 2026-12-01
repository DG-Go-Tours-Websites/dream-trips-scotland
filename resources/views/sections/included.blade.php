{{-- Dark panel listing what a group tour includes. --}}
@php $art = $images[$content['image'] ?? 0] ?? null; @endphp
<section class="bg-white px-2.5 py-6" aria-labelledby="included-heading">
    <div class="mx-auto grid max-w-site items-stretch overflow-hidden rounded-[20px] bg-deep text-white lg:grid-cols-2">
        <div class="p-6 font-ui lg:p-12">
            <h2 id="included-heading" class="font-ui text-[26px] font-bold leading-8 lg:text-[32px] lg:leading-10">{{ $content['heading'] }}</h2>
            <ul class="mt-6 space-y-4">
                @foreach ($content['items'] as $item)
                    <li class="flex gap-3">
                        <x-icon name="check" class="mt-1 size-4 stroke-[3]" />
                        <div>
                            <h3 class="font-ui text-base font-bold">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-[15px] leading-6 text-white/90">{{ $item['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        @if ($art?->url())
            <x-media :media="$art" sizes="(min-width: 1024px) 50vw, 100vw" class="h-full min-h-[260px] w-full object-cover" />
        @else
            <x-media :media="$art" alt="" class="hidden min-h-[260px] lg:flex" />
        @endif
    </div>
</section>

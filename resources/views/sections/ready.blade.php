{{-- Closing invitation. With a photo it sits left on a blue wash; without one it is centred on white. --}}
@php
    $photo = array_key_exists('image', $content);
    $id = \Illuminate\Support\Str::slug($content['heading']);
@endphp
<section @class(['relative isolate overflow-hidden py-14 lg:py-[100px]', 'bg-brand-deep text-white' => $photo, 'bg-white text-center' => ! $photo]) aria-labelledby="{{ $id }}">
    @if ($photo)
        @if (($art = $images[$content['image']] ?? null)?->url())
            <x-media :media="$art" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
        @endif
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(100deg,#01406ee6_0%,#01406e99_40%,#02223666_100%)]"></div>
    @endif
    <div class="container-site">
        <div @class(['max-w-[520px]' => $photo, 'mx-auto max-w-[860px]' => ! $photo])>
            <h2 id="{{ $id }}" class="text-[33px] font-bold leading-[1.1] tracking-[1.65px] lg:text-[44px]">{{ $content['heading'] }}</h2>
            @foreach ($content['paragraphs'] ?? [] as $paragraph)
                <p class="mt-4 text-lg leading-[27px]">{{ $paragraph }}</p>
            @endforeach
            <p class="mt-8">
                <x-enquiry-link :form="$content['heading']" class="inline-flex min-h-[50px] items-center bg-cta px-8 text-lg font-medium text-white hover:bg-cta-hover">{{ $content['button'] }}</x-enquiry-link>
            </p>
        </div>
    </div>
</section>

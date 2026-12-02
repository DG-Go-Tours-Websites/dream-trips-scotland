{{-- Downloadable travel guides. A visitor asks for one with the enquiry form. --}}
<section class="bg-pale py-14 lg:py-[80px]" aria-labelledby="guides-heading">
    <div class="container-site">
        <h2 id="guides-heading" class="text-center text-[30px] font-bold text-heading lg:text-[40px]">{{ $content['heading'] }}</h2>
        <ul class="mt-10 flex flex-wrap justify-center gap-[30px]">
            @foreach ($content['items'] as $item)
                <li class="flex w-full max-w-[400px] flex-col bg-white shadow-card">
                    <x-media :media="$images[$item['image'] ?? 0] ?? null" alt="" sizes="400px" class="h-[220px] w-full object-cover" />
                    <div class="flex grow flex-col items-start p-6">
                        <h3 class="text-[22px] font-bold leading-7 text-heading">{{ $item['title'] }}</h3>
                        <p class="mt-3 grow text-base leading-6">{{ $item['text'] }}</p>
                        <x-enquiry-link :form="'Travel guide: '.$item['title']" class="mt-5 inline-flex min-h-11 items-center bg-cta px-6 text-base font-medium text-white hover:bg-cta-hover">{{ $item['button'] }}</x-enquiry-link>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

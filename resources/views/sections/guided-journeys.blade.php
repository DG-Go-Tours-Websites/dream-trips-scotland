{{-- Three journey cards on a picture background (Small Group Tours): cards 403 wide, photo 250 tall, 40px apart.
     The picture is a cover background, fixed while the page scrolls on desktop (it scrolls on tablet and phone, as on the old page), under a 97% pale overlay so it only just shows and the text stays readable. --}}
@php $id = \Illuminate\Support\Str::slug($content['heading']); $art = $images[$content['image'] ?? 0] ?? null; $esc = ($content['fit'] ?? null) === 'esc'; $stack = ! empty($content['stack_on_phone']); $bulletImage = $content['bullet_image'] ?? null; @endphp
<section class="relative isolate overflow-hidden bg-[#f0f3f7] bg-cover bg-center py-[90px] before:absolute before:inset-0 before:bg-[#f0f3f7] before:opacity-[0.97] max-md:px-[25px] lg:bg-fixed lg:min-h-[1097px]" @if ($art?->url()) style="background-image: url('{{ $art->url() }}')" @endif aria-labelledby="{{ $id }}">
    <div class="relative mx-auto max-w-[1330px] md:px-5">
        <x-section-heading :id="$id" :size="$esc ? 'pk' : 'b'" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text'] ?? null" intro="max-w-[340px] md:max-w-[672px] lg:max-w-[1100px]" />
        {{-- A swipeable row on phones: the next card peeks in from the right (the row runs 25px past the page padding) and dashes show the position. Three columns from 768px. --}}
        <x-carousel label="Guided journeys" dot="w-10" track="gap-4 md:grid md:grid-cols-3 md:gap-5 md:overflow-visible lg:gap-10 {{ $stack ? 'max-md:flex-col max-md:gap-5 max-md:overflow-visible' : '' }}" class="mt-[40px] {{ $stack ? '' : 'max-md:-mr-[25px]' }}">
            @foreach ($content['items'] as $item)
                <li class="flex flex-col {{ $stack ? 'max-md:w-full' : 'max-md:w-[85%]' }}">
                    <div class="relative h-[200px] overflow-hidden md:h-[250px]">
                        <x-media :media="$images[$item['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 403px, 90vw" class="absolute inset-0 size-full object-cover" />
                        <div class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent px-5 pb-[10px] pt-10 text-white">
                            <p class="flex items-center gap-2 font-tight text-sm leading-[21px]"><x-icon name="star" class="size-4 text-star" /> {{ $item['reviews'] }} Customer Reviews</p>
                        </div>
                    </div>
                    <div class="flex min-h-[387px] grow flex-col gap-[15px] bg-white p-5">
                        <div>
                            <h3 class="font-display text-[22px] font-semibold leading-[22px] tracking-[1.1px] text-[#202020]">{{ $item['title'] }}</h3>
                            <p class="mt-3 text-[13px] font-normal uppercase leading-[22.75px] text-[#0b73ba]">{{ $content['label'] }}</p>
                            <p class="{{ $esc ? 'mt-[22px] ' : '' }}text-[17px] leading-[29.75px] text-ink">{{ $item['text'] }}</p>
                        </div>
                        <ul>
                            @foreach ($item['bullets'] as $bullet)
                                @if ($bulletImage)
                                    {{-- Group Tours: the old page's small waving flag picture, 18px, vertically centred on the text like the old page (vertical-align: middle). --}}
                                    <li class="flex items-baseline gap-2 text-base leading-[30px]"><span class="relative top-[5px] inline-block size-[18px] shrink-0 bg-contain bg-left-top bg-no-repeat" style="background-image: url('{{ asset($bulletImage) }}')" aria-hidden="true"></span> {{ $bullet }}</li>
                                @else
                                    <li class="flex items-start gap-2 {{ $esc ? 'text-base leading-[30px] md:text-[17px] md:leading-[33px]' : 'text-base leading-[30px]' }}"><x-icon :name="$esc ? 'saltire' : 'flag'" class="mt-2 size-3.5 shrink-0 text-[#0973bd]" /> {{ $bullet }}</li>
                                @endif
                            @endforeach
                        </ul>
                        @if ($esc)<hr class="mt-auto border-[#d1d1d1]">@endif
                        <x-enquiry-link :form="$item['title'].' quote'" class="{{ $esc ? '' : 'mt-auto' }} inline-flex min-h-[50px] w-full items-center justify-center bg-cta px-[30px] py-2.5 text-center text-lg font-medium leading-[30px] text-white {{ ! empty($content['button_caps']) ? 'uppercase' : '' }} hover:bg-cta-hover">
                            {{ $content['button'] }}<span class="sr-only">: {{ $item['title'] }}</span>
                        </x-enquiry-link>
                    </div>
                </li>
            @endforeach
        </x-carousel>
    </div>
</section>

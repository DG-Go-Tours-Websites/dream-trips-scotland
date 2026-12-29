{{-- Photo (632 x 578) beside a list of questions whose answers are page data (Small Group Tours). --}}
@php
    $id = \Illuminate\Support\Str::slug($content['heading']);
    // With no photo the questions are one centred column (Escorted Tours).
    $hasImage = ! empty($content['image']);
@endphp
<section @class(['max-md:px-[15px]', 'bg-[#f4f6f7] py-[90px] lg:min-h-[1036px]' => $hasImage, 'bg-white py-14 lg:py-[80px]' => ! $hasImage, 'lg:min-h-[var(--sec-h)]' => ! empty($content['min_h'])]) @if (! empty($content['min_h'])) style="--sec-h: {{ (int) $content['min_h'] }}px" @endif aria-labelledby="{{ $id }}">
    <div class="mx-auto max-w-[1330px] md:px-5">
        <x-section-heading :id="$id" size="a" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text'] ?? null" intro="max-w-[340px] md:max-w-[593px] lg:max-w-[980px]" class="max-md:px-2.5" />
        <div @class(['mt-[40px] grid gap-5', 'lg:grid-cols-[632px_638px] lg:justify-between lg:gap-[55px]' => $hasImage, 'mx-auto max-w-[650px]' => ! $hasImage])>
            @if ($hasImage)
            <div class="relative hidden h-[578px] sm:block">
                <x-media :media="$images[$content['image'] ?? 0] ?? null" sizes="(min-width: 1024px) 632px, 100vw" class="absolute inset-0 size-full object-cover" />
            </div>
            @endif
            <div class="space-y-2.5 self-start">
                @foreach ($content['items'] as $item)
                    <details class="group bg-[rgba(187,216,235,0.27)]" @if ($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-[25px] md:py-[20.5px] font-display text-[18px] font-semibold leading-[27px] tracking-[0.9px] text-heading [&::-webkit-details-marker]:hidden">
                            <span>{{ $item['q'] }}</span>
                            <x-icon name="chevron-down" class="size-4 shrink-0 rotate-180 text-ink transition-transform group-open:rotate-0" />
                        </summary>
                        <p class="px-5 pb-8 pt-4 text-[17px] leading-[20.4px] tracking-[0.8px] text-ink">{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
<x-json-ld :data="['@type' => 'FAQPage', 'mainEntity' => collect($content['items'])->map(fn ($i) => ['@type' => 'Question', 'name' => $i['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['a']]])->all()]" />

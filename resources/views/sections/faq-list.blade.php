{{-- Questions and answers in category groups, numbered 1 to N, with matching FAQPage structured data. --}}
@php
    $groups = $faqs->groupBy(fn ($faq) => trim((string) $faq->category));
    $number = 0;
    $plain = fn ($faq) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '</li>'], ' ', (string) $faq->answer)), ENT_QUOTES | ENT_HTML5)));
@endphp
<section class="bg-white py-14 lg:py-[80px]" aria-labelledby="faq-heading">
    <div class="container-site">
        <x-section-heading id="faq-heading" :heading="$content['heading']" :text="$content['text'] ?? null" />
        <div class="mx-auto mt-10 max-w-3xl space-y-8">
            @foreach ($groups as $category => $items)
                <div>
                    @if ($category !== '')
                        <h3 class="mb-3 font-ui text-lg font-bold text-heading">{{ $category }}</h3>
                    @endif
                    <div class="space-y-3">
                        @foreach ($items as $faq)
                            @php($number++)
                            <x-disclosure :title="$number.'. '.$faq->question" :open="$loop->first">
                                {{-- Answers saved in the admin are cleaned by HtmlSanitizer; older plain-text answers are escaped. --}}
                                @if (str_starts_with(ltrim((string) $faq->answer), '<'))
                                    {!! $faq->answer !!}
                                @else
                                    <p>{{ $faq->answer }}</p>
                                @endif
                            </x-disclosure>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <p class="mt-8 text-center"><a href="/terms-and-conditions" class="inline-flex min-h-11 items-center text-brand-dark underline">Read the full Terms and Conditions</a></p>
    </div>
</section>
@if ($faqs->isNotEmpty())
    <x-json-ld :data="['@type' => 'FAQPage', 'mainEntity' => $faqs->values()->map(fn ($faq) => ['@type' => 'Question', 'name' => $faq->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $plain($faq)]])->all()]" />
@endif

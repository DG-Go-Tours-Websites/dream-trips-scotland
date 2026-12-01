{{-- Questions and answers, with matching FAQPage structured data. --}}
<section class="bg-white py-14 lg:py-[80px]" aria-labelledby="faq-heading">
    <div class="container-site">
        <x-section-heading id="faq-heading" :heading="$content['heading']" :text="$content['text'] ?? null" />
        <div class="mx-auto mt-10 max-w-3xl space-y-3">
            @foreach ($faqs as $faq)
                <x-disclosure :title="$faq->question" :open="$loop->first">
                    <p>{{ $faq->answer }}</p>
                </x-disclosure>
            @endforeach
        </div>
        <p class="mt-8 text-center"><a href="/terms-and-conditions" class="inline-flex min-h-11 items-center text-brand-dark underline">Read the full Terms and Conditions</a></p>
    </div>
</section>
@if ($faqs->isNotEmpty())
    <x-json-ld :data="['@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($faq) => ['@type' => 'Question', 'name' => $faq->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer]])->all()]" />
@endif

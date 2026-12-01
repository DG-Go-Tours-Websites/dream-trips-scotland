{{-- The quote page: the same form the "Enquire Now" pop-up shows, as a page. --}}
<x-page-banner :title="$content['heading']" :text="$content['text']" />
<section class="bg-pale py-12 lg:py-16" aria-labelledby="quote-form-heading">
    <div class="container-site">
        <x-form-card class="mx-auto max-w-2xl">
            <h2 id="quote-form-heading" class="mb-4 text-center text-2xl font-bold text-heading">{{ $content['form_heading'] }}</h2>
            <x-enquiry-form uid="quote" form="Quote page" extended />
        </x-form-card>
    </div>
</section>

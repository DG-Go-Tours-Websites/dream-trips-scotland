{{-- Shown after an enquiry. The greeting and conversion event appear only straight after sending. --}}
@php $sent = session('enquiry'); @endphp
<x-page-banner :title="$content['heading']" />
@if ($sent)
    <div class="border-b border-[#bfe0c8] bg-[#eef8f1] py-5" role="status">
        <p class="container-site flex flex-wrap items-center justify-center gap-3 text-center text-lg font-medium text-trust">
            <x-icon name="check-circle" class="size-6" />
            Thank you, {{ $sent['first_name'] }}. We have received your enquiry{{ $sent['package_name'] ? ' about '.$sent['package_name'] : '' }}.
        </p>
    </div>
    {{-- Conversion event for Google Tag Manager. No personal details are included. --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({{ Js::from(['event' => 'enquiry_conversion', 'form_name' => $sent['form_name'], 'package_name' => $sent['package_name'] ?? '', 'enquiry_id' => $sent['id']]) }});
    </script>
@endif
<section class="bg-white py-12 lg:py-16" aria-labelledby="thanks-heading">
    <div class="container-site text-center">
        @if (($art = $images[$content['image'] ?? 0] ?? null)?->url())
            <x-media :media="$art" sizes="(min-width: 1024px) 1024px, 100vw" class="mx-auto mb-10 h-auto w-full max-w-[1024px]" />
        @endif
        <h2 id="thanks-heading" class="text-[28px] font-bold text-cta-dark lg:text-4xl">{{ $content['subheading'] }}</h2>
        @foreach ($content['paragraphs'] as $paragraph)
            <p class="mx-auto mt-5 max-w-[860px] text-lg leading-[27px]">{{ $paragraph }}</p>
        @endforeach
    </div>
</section>

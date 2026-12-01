{{-- Structured data for one package. Ratings are left out: Google does not allow self-published ones. --}}
@props(['package', 'image' => null, 'description' => null])
@php
    $trip = array_filter([
        '@type' => 'TouristTrip',
        'name' => $package->title,
        'description' => $description,
        'url' => route('packages.show', $package),
        'image' => $image?->url(1200) ? url($image->url(1200)) : null,
        'provider' => ['@id' => url('/').'#organisation'],
        'itinerary' => $package->itineraryDays->isEmpty() ? null : [
            '@type' => 'ItemList',
            'itemListElement' => $package->itineraryDays->values()->map(fn ($day, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $day->title])->all(),
        ],
        'offers' => $package->price ? [
            '@type' => 'Offer',
            'price' => $package->price,
            'priceCurrency' => $package->currency ?: 'USD',
            'url' => route('packages.show', $package),
        ] : null,
    ]);
@endphp
<x-json-ld :data="$trip" />
@if ($package->faqs->isNotEmpty())
    <x-json-ld :data="['@type' => 'FAQPage', 'mainEntity' => $package->faqs->map(fn ($faq) => ['@type' => 'Question', 'name' => $faq->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer]])->all()]" />
@endif

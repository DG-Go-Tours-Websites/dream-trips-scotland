{{--
    A link that opens the quote pop-up. Without JavaScript it goes to the quote page.
    <x-enquiry-link form="Package quote" :package="$package" class="…">Get Quote</x-enquiry-link>
--}}
@props(['form' => 'Header quote', 'package' => null])
@php
    $detail = ['form' => $form, 'packageId' => $package?->id, 'packageName' => $package?->title];
@endphp
<a href="/get-quote" {{ $attributes }} aria-haspopup="dialog"
   x-data @click.prevent="$dispatch('open-enquiry', {{ Js::from($detail) }})">{{ $slot }}</a>

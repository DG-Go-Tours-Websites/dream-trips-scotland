{{-- Structured data for search engines. --}}
@props(['data'])
@php
    // Built inside a PHP block: written in markup, "context" with an "at" sign is a Blade command.
    $json = json_encode(['@context' => 'https://schema.org'] + $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
@endphp
<script type="application/ld+json">{!! $json !!}</script>

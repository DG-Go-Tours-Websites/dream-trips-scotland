{{--
    Long-form text (legal pages, articles) with company details filled in from settings.
    The HTML is trusted: it comes from the database, written by the seeder or an administrator.
--}}
@props(['html'])
@php
    $text = strtr($html, [
        '{company}' => e(site('legal_name')),
        '{phone}' => e(site('phone')),
        '{email}' => e(site('email')),
        '{address}' => e(site('address')),
    ]);
@endphp
<div {{ $attributes->class('prose-site') }}>{!! $text !!}</div>

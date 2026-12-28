{{-- Code added in the admin Header & Footer tab for one place: <x-custom-code placement="head" /> (head, body_start, body_end). --}}
@props(['placement'])
{{ app(\App\Services\CodeSnippets::class)->html($placement, request()->path()) }}

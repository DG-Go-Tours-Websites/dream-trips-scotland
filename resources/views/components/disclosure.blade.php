{{--
    One collapsible item. Uses <details>, so it works without JavaScript.
    <x-disclosure title="Question" :open="true">Answer</x-disclosure>
--}}
@props(['title', 'open' => false])
<details {{ $attributes->class('group border border-[#e1e6eb] bg-white') }} @if ($open) open @endif>
    <summary class="flex min-h-[48px] cursor-pointer list-none items-center justify-between gap-4 bg-card px-4 py-3 font-ui text-base font-semibold text-heading [&::-webkit-details-marker]:hidden">
        <span>{{ $title }}</span>
        <x-icon name="chevron-down" class="size-4 text-cta transition-transform group-open:rotate-180" />
    </summary>
    <div class="space-y-3 border-t border-[#e1e6eb] p-4 text-base leading-7">{{ $slot }}</div>
</details>

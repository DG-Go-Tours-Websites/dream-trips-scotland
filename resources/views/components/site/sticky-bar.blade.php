{{--
    Contact bar fixed to the bottom of the screen on every public page: a line of text, the phone number
    and the quote button. Phones show only the number and the button. A spacer after the footer keeps
    the bar from covering the end of the page.
--}}
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-[#dde3e8] bg-[#eceff1] shadow-[0_-2px_10px_rgba(1,44,73,0.08)]" role="region" aria-label="Contact our travel specialists">
    <div class="mx-auto flex h-16 w-full max-w-[1390px] items-center justify-between gap-3 px-4 lg:h-[72px]">
        <p class="hidden font-ui text-lg text-navy lg:block">Consult with our Travel Specialists at</p>
        <a href="{{ site()->telHref() }}" class="flex min-h-11 items-center gap-2.5 font-ui text-lg font-medium italic text-brand hover:text-brand-dark sm:text-xl lg:text-2xl">
            <x-icon name="phone" class="size-5 shrink-0 text-cta lg:size-6" />
            <span><span class="sr-only">Call </span>{{ site('phone') }}</span>
        </a>
        <x-enquiry-link form="Sticky bar quote" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-[3px] bg-cta px-4 font-ui text-sm font-medium uppercase text-white hover:bg-cta-hover sm:px-6 lg:min-h-[54px] lg:px-8 lg:text-lg">
            Get Quote <x-icon name="arrow-right" class="size-4 lg:size-5" />
        </x-enquiry-link>
    </div>
</div>
<div class="h-16 lg:h-[72px]" aria-hidden="true"></div>

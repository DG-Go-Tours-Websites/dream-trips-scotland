{{-- Needs JavaScript: without it no tracking tags run, so there is nothing to choose. --}}
@php $button = 'inline-flex min-h-11 flex-1 items-center justify-center border border-brand px-4 font-ui text-sm font-semibold'; @endphp
<div x-data="cookieBanner" @open-cookie-settings.window="settings()">
    <section class="fixed inset-x-2 bottom-[72px] z-[45] lg:bottom-[80px] mx-auto max-w-[560px] rounded-lg border border-mist bg-white p-4 text-ink shadow-2xl sm:left-4 sm:right-auto sm:mx-0 sm:p-5"
             aria-labelledby="cookie-heading" x-show="open" x-cloak style="display: none">
        <h2 id="cookie-heading" class="text-lg font-bold">We value your privacy</h2>
        <p class="mt-1 font-ui text-sm leading-6">
            We use cookies to run this site and, if you agree, to measure visits and advertising.
            <a href="/privacy-policy" class="underline">Privacy Policy</a>
        </p>

        <fieldset class="mt-3 space-y-2 font-ui text-sm" x-show="customising">
            <legend class="sr-only">Cookie categories</legend>
            <label class="flex items-start gap-3"><input type="checkbox" class="mt-0.5 size-5 accent-brand" checked disabled> <span><b>Necessary</b>: forms and security. Always on.</span></label>
            <label class="flex items-start gap-3"><input type="checkbox" class="mt-0.5 size-5 accent-brand" x-model="analytics"> <span><b>Analytics</b>: how the site is used.</span></label>
            <label class="flex items-start gap-3"><input type="checkbox" class="mt-0.5 size-5 accent-brand" x-model="marketing"> <span><b>Advertising</b>: which advert brought you here, and ad measurement.</span></label>
        </fieldset>

        <div class="mt-4 flex flex-wrap gap-2">
            <button type="button" class="{{ $button }} text-brand-dark" x-show="! customising" @click="customising = true">Customise</button>
            <button type="button" class="{{ $button }} text-brand-dark" x-show="customising" @click="choose(analytics, marketing)">Save choices</button>
            <button type="button" class="{{ $button }} text-brand-dark" @click="choose(false, false)">Reject All</button>
            <button type="button" class="{{ $button }} bg-brand text-white" @click="choose(true, true)">Accept All</button>
        </div>
    </section>
</div>

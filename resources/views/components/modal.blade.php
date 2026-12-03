{{-- The quote pop-up, included once in the layout. --}}
@php
    $returning = old('uid') === 'modal';
    $initial = ['form' => old('form_name'), 'packageId' => old('package_id'), 'packageName' => old('package_name')];
@endphp
<div x-data="enquiryModal({{ $returning ? 'true' : 'false' }}, {{ Js::from($returning ? $initial : (object) []) }})"
     @open-enquiry.window="show($event.detail)" @keydown.escape.window="close()">
    <div class="js-only fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/70 p-2 sm:p-6" x-show="open" x-cloak @click.self="close()">
        <div class="relative my-auto w-full max-w-[600px] overflow-hidden rounded-lg bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="enquiry-title" x-trap.inert.noscroll="open">
            <button type="button" class="absolute right-3 top-3 flex size-10 items-center justify-center text-navy hover:text-brand" @click="close()" aria-label="Close">
                <x-icon name="close" class="size-6" />
            </button>
            <div class="px-4 pb-4 pt-4 sm:px-8 sm:pb-7 sm:pt-7">
                <div class="pr-10">
                    <h2 id="enquiry-title" class="font-ui text-xl font-bold leading-tight text-navy sm:text-[26px]">Get an Instant Quote</h2>
                    <p class="mt-1.5 hidden font-ui text-base text-[#4a5a66] sm:block">It takes less than a minute. No obligation.</p>
                    <p class="mt-1 font-ui text-sm font-semibold text-brand-dark sm:text-base" x-show="packageName" x-text="packageName"></p>
                </div>
                <x-enquiry-form uid="modal" form="Header quote" extended modal button="Get My Free Quote" class="mt-3 sm:mt-4" />
            </div>
        </div>
    </div>
</div>

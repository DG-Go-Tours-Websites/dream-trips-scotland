{{-- The quote pop-up, included once in the layout. --}}
@php
    $returning = old('uid') === 'modal';
    $initial = ['form' => old('form_name'), 'packageId' => old('package_id'), 'packageName' => old('package_name')];
@endphp
<div x-data="enquiryModal({{ $returning ? 'true' : 'false' }}, {{ Js::from($returning ? $initial : (object) []) }})"
     @open-enquiry.window="show($event.detail)" @keydown.escape.window="close()">
    <div class="js-only fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/70 p-3 sm:p-6" x-show="open" x-cloak @click.self="close()">
        <div class="relative my-auto w-full max-w-xl overflow-hidden rounded-lg bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="enquiry-title" x-trap.inert.noscroll="open">
            <div class="bg-brand-deep px-5 py-5 text-center text-white sm:px-12">
                <h2 id="enquiry-title" class="text-2xl font-bold tracking-wide">Get an Instant Quote</h2>
                <p class="mt-2 font-ui text-sm">Compare 100s of Packages to find the Best Value Dream Trips to Scotland.</p>
                <p class="mt-1 font-ui text-sm font-semibold" x-show="packageName" x-text="packageName"></p>
            </div>
            <button type="button" class="absolute right-2 top-2 flex size-10 items-center justify-center text-white" @click="close()" aria-label="Close">
                <x-icon name="close" class="size-6" />
            </button>
            <div class="p-5">
                <p class="mb-3 text-center font-ui text-sm text-muted">Fill out the form below</p>
                <x-enquiry-form uid="modal" form="Header quote" extended modal />
            </div>
        </div>
    </div>
</div>

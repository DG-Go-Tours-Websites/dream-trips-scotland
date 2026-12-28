{{--
    THE enquiry form. Every form on the site uses this component so behaviour stays identical.
    It posts to EnquiryController; the rules are in StoreEnquiryRequest.

    uid       prefix that keeps element ids unique when a page has several forms
    form      form name saved with the enquiry
    extended  also ask time of year, group size and nights (pop-up and package forms)
    modal     bind the form name and package to the pop-up's Alpine state
    package   the package a package page form is about
    The slot adds extra hidden inputs (the survey answers).
--}}
@props(['uid', 'form', 'extended' => false, 'modal' => false, 'button' => 'Submit', 'package' => null, 'secondQuote' => true])
@php
    $id = fn (string $field) => "{$uid}-{$field}";
    // Only the form that was sent shows its errors and keeps what was typed.
    $active = old('uid') === $uid;
    $value = fn (string $field, $default = '') => $active ? old($field, $default) : $default;
    $invalid = fn (string $field) => $active && $errors->has($field)
        ? new \Illuminate\Support\HtmlString('aria-invalid="true" aria-describedby="'.e($id($field)).'-error"')
        : '';
    $recaptcha = app(\App\Services\Recaptcha::class);
    $robotCheck = $recaptcha->enabled();
    $siteKey = $recaptcha->siteKey();
    $available = ! $robotCheck || $siteKey; // with the check switched off in the admin, no key is needed
    // The pop-up shows each field's name inside the box (the label stays for screen readers) on a six-column grid.
    $hint = fn (string $text) => $modal ? new \Illuminate\Support\HtmlString('placeholder="'.e($text).'"') : '';
    $span = fn (string $normal, string $popup) => $modal ? $popup : $normal;
    $choose = fn (string $name) => $modal ? $name : 'Please select...';
@endphp
<form method="post" action="{{ route('enquiry.store') }}" id="{{ $uid }}-form" {{ $attributes->class(['scroll-mt-24 text-left', '[&_.field-label]:sr-only [&_.field]:min-h-10 sm:[&_.field]:min-h-[44px] [&_.field]:rounded-lg [&_.field]:border-[#c9d3dc] [&_.field]:px-3 sm:[&_.field]:px-3.5 [&_.field]:py-1.5 sm:[&_.field]:py-2 [&_.field::placeholder]:text-[#8a97a3]' => $modal]) }}
      x-data="enquiryForm({{ Js::from($robotCheck ? $siteKey : null) }}, {{ Js::from($robotCheck) }})" @focusin="captcha()" @submit="submit($event)">
    @csrf
    <input type="hidden" name="uid" value="{{ $uid }}">
    <input type="hidden" name="form_name" value="{{ $form }}" @if ($modal) :value="form" @endif>
    <input type="hidden" name="page_url" value="{{ url()->full() }}">
    <input type="hidden" name="consent_version" value="{{ \App\Support\Consent::VERSION }}">
    @if ($modal)
        <input type="hidden" name="package_id" :value="packageId">
        <input type="hidden" name="package_name" :value="packageName">
    @elseif ($package)
        <input type="hidden" name="package_id" value="{{ $package->id }}">
        <input type="hidden" name="package_name" value="{{ $package->title }}">
    @endif
    {{ $slot }}

    @if ($active && ($errors->any() || session('enquiry_expired') || session('enquiry_limited')))
        <div class="mb-3 rounded border border-urgent bg-white p-3 font-ui text-sm text-urgent" role="alert">
            @if (session('enquiry_expired'))
                Your page had been open for a while, so nothing was sent. Please tick the boxes and send again.
            @elseif (session('enquiry_limited'))
                Too many attempts from your connection. Please wait a few minutes, or call
                <a class="underline" href="{{ site()->telHref() }}">{{ site('phone') }}</a>.
            @else
                Your enquiry has not been sent yet. Please check the highlighted fields.
            @endif
        </div>
    @endif

    {{-- Honeypot: hidden from people, tempting to bots. --}}
    <div class="absolute -left-[9999px]" aria-hidden="true">
        <label for="{{ $id('website') }}">Leave this field empty</label>
        <input id="{{ $id('website') }}" type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div @class(['grid gap-3 sm:grid-cols-2' => ! $modal, 'grid grid-cols-6 gap-2 sm:gap-3' => $modal])>
        <x-form.field label="First name" :for="$id('first_name')" name="first_name" :show="$active" required :class="$span('', 'col-span-3')">
            <input class="field oai-first-name" id="{{ $id('first_name') }}" name="first_name" value="{{ $value('first_name') }}" autocomplete="given-name" maxlength="80" {{ $hint('First name *') }} required {{ $invalid('first_name') }}>
        </x-form.field>
        <x-form.field label="Last name" :for="$id('last_name')" name="last_name" :show="$active" required :class="$span('', 'col-span-3')">
            <input class="field oai-last-name" id="{{ $id('last_name') }}" name="last_name" value="{{ $value('last_name') }}" autocomplete="family-name" maxlength="80" {{ $hint('Last name *') }} required {{ $invalid('last_name') }}>
        </x-form.field>
        <x-form.field label="Email" :for="$id('email')" name="email" :show="$active" required :class="$span('sm:col-span-2', 'col-span-6')">
            <input class="field oai-email" id="{{ $id('email') }}" type="email" name="email" value="{{ $value('email') }}" autocomplete="email" maxlength="190" {{ $hint('Email *') }} required {{ $invalid('email') }}>
        </x-form.field>
        <x-form.field label="Country code" :for="$id('country_code')" name="country_code" :show="$active" required :class="$span('', 'col-span-2')">
            <select class="field oai-phone-cc" id="{{ $id('country_code') }}" name="country_code" autocomplete="country" required @change="countryChanged()" {{ $invalid('country_code') }}>
                @foreach (config('site.country_codes') as $iso => [$label, $dial, $digits])
                    {{-- The pop-up's country box is narrow, so it shows the short form ("US +1"). --}}
                    <option value="{{ $iso }}" data-dial="{{ $dial }}" data-digits="{{ $digits }}" @selected($value('country_code', 'US') === $iso)>{{ $modal ? $iso.' '.$dial : $label }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field label="Phone" :for="$id('phone')" name="phone" :show="$active" required :class="$span('', 'col-span-4')">
            <input class="field oai-phone" id="{{ $id('phone') }}" type="tel" name="phone" value="{{ $value('phone') }}" autocomplete="tel-national" inputmode="numeric" maxlength="30" @input="phoneTyped()" @blur="phoneBlurred()" {{ $hint('Phone *') }} required {{ $invalid('phone') }}>
        </x-form.field>

        @if ($extended)
            <x-form.field label="Time of year" :for="$id('time_of_year')" name="time_of_year" :show="$active" :class="$span('', 'col-span-2')">
                <select class="field" id="{{ $id('time_of_year') }}" name="time_of_year" {{ $invalid('time_of_year') }}>
                    <option value="">{{ $choose('Season') }}</option>
                    @foreach (config('site.seasons') as $season)
                        <option @selected($value('time_of_year') === $season)>{{ $season }}</option>
                    @endforeach
                </select>
            </x-form.field>
            @foreach (['group_size' => 'People in your group', 'nights' => 'Nights'] as $field => $label)
                <x-form.field :label="$label" :for="$id($field)" :name="$field" :show="$active" :class="$span('', 'col-span-2')">
                    <select class="field" id="{{ $id($field) }}" name="{{ $field }}" {{ $invalid($field) }}>
                        <option value="">{{ $choose($field === 'group_size' ? 'People' : 'Nights') }}</option>
                        @foreach ([...range(1, 20), '21+'] as $number)
                            <option @selected((string) $value($field) === (string) $number)>{{ $number }}</option>
                        @endforeach
                    </select>
                </x-form.field>
            @endforeach
        @endif

        <x-form.field label="Preferred travel date (approx.)" :for="$id('travel_date')" name="travel_date" :show="$active" required :class="$span($secondQuote ? '' : 'sm:col-span-2', 'col-span-6')">
            {{-- A click anywhere in the box opens the calendar. In the pop-up the field's name shows inside the box while it is empty. --}}
            <div class="relative" x-data="{ empty: {{ $value('travel_date') ? 'false' : 'true' }} }">
                <input id="{{ $id('travel_date') }}" type="date" name="travel_date" value="{{ $value('travel_date') }}" min="{{ now()->toDateString() }}" required {{ $invalid('travel_date') }}
                       x-on:click="openCalendar($el)" x-on:invalid="$el.setCustomValidity($el.validity.rangeUnderflow ? 'Choose today or a later date.' : 'Please choose your preferred travel date.')"
                       x-on:input="empty = ! $el.value; $el.setCustomValidity('')" x-on:change="empty = ! $el.value; $el.setCustomValidity('')"
                       @class(['field cursor-pointer', 'peer' => $modal]) @if ($modal) :class="empty && 'text-transparent focus:text-ink'" @endif>
                @if ($modal)
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-base text-[#8a97a3] peer-focus:hidden" x-show="empty" aria-hidden="true">Preferred travel date (approx.) *</span>
                @endif
            </div>
        </x-form.field>
        @if ($secondQuote && ! $modal)
        <x-form.field label="Would you like a second quote from a partner?" :for="$id('second_quote')" name="second_quote" :show="$active" :class="$span('sm:col-span-2', 'col-span-6 sm:col-span-3')">
            <select class="field" id="{{ $id('second_quote') }}" name="second_quote" {{ $invalid('second_quote') }}>
                <option value="">{{ $choose('Want a second quote?') }}</option>
                @foreach (config('site.second_quote_options') as $option)
                    <option @selected($value('second_quote') === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </x-form.field>
        @endif
        <x-form.field label="Special request" :for="$id('special_request')" name="special_request" :show="$active" :class="$span('sm:col-span-2', 'col-span-6')">
            <textarea @class(['field', 'max-sm:!min-h-10 max-sm:h-10' => $modal]) id="{{ $id('special_request') }}" name="special_request" rows="{{ $modal ? 2 : 3 }}" {{ $hint('Special request') }} maxlength="3000" {{ $invalid('special_request') }}>{{ $value('special_request') }}</textarea>
        </x-form.field>
    </div>

    <div @class(['flex items-start gap-3', 'mt-4' => ! $modal, 'mt-2.5 sm:mt-3.5' => $modal])>
        <input class="mt-0.5 size-5 shrink-0 accent-brand" id="{{ $id('consent') }}" type="checkbox" name="consent" value="1" required {{ $invalid('consent') ?: $invalid('consent_version') }}>
        <label for="{{ $id('consent') }}" @class(['font-ui text-xs leading-5', 'text-ink' => ! $modal, '!text-[11px] !leading-4 text-[#4a5a66] [&_a]:font-bold [&_a]:text-navy' => $modal])>{{ \App\Support\Consent::html() }}@if ($modal) <span class="text-urgent" aria-hidden="true">*</span>@endif</label>
    </div>
    @if ($active)
        @foreach (['consent', 'consent_version'] as $field)
            @error($field)
                <p id="{{ $id($field) }}-error" class="mt-1 font-ui text-sm text-urgent">{{ $message }}</p>
            @enderror
        @endforeach
    @endif

    <div @class(['mt-4' => ! $modal, 'mt-2 sm:mt-3' => $modal])>
        @if (! $robotCheck)
            <div x-ref="captcha"></div>
        @elseif ($siteKey)
            <div x-ref="captcha" class="min-h-[78px]"></div>
            <noscript><p class="font-ui text-sm text-urgent">This form needs JavaScript for the “I’m not a robot” check. Please call {{ site('phone') }} or email {{ site('email') }}.</p></noscript>
        @else
            <div x-ref="captcha"></div>
            <p class="font-ui text-sm text-urgent">Online enquiries are unavailable at the moment. Please call {{ site('phone') }} or email {{ site('email') }}.</p>
        @endif
        <p class="mt-1 font-ui text-sm text-urgent" role="alert" x-show="captchaError" x-text="captchaError" x-cloak></p>
        @if ($active)
            @error('g-recaptcha-response')
                <p class="mt-1 font-ui text-sm text-urgent">{{ $message }}</p>
            @enderror
        @endif
    </div>

    <x-button type="submit" :class="'w-full disabled:cursor-wait disabled:opacity-70'.($modal ? ' mt-2.5 sm:mt-3.5 min-h-12 sm:min-h-[52px] rounded-none font-ui !text-base font-bold uppercase tracking-[2px]' : ' mt-4')" :disabled="! $available" x-bind:disabled="sending || {{ $available ? 'false' : 'true' }}">
        <span x-show="! sending">{{ $button }}</span>
        <span x-show="sending" x-cloak>Sending…</span>
    </x-button>
</form>

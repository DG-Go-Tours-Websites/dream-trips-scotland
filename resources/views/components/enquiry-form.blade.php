{{--
    THE enquiry form. Every form on the site uses this component so behaviour stays identical.

    uid       prefix that keeps element ids unique when a page has several forms
    form      form name saved with the enquiry
    extended  also ask time of year, group size and nights (pop-up and package forms)
    modal     bind the form name and package to the pop-up's Alpine state
    package   the package a package page form is about
    The slot adds extra hidden inputs (the survey answers).

    NOTE: sending is not connected yet (build phase 3 adds validation, reCAPTCHA and storage).
--}}
@props(['uid', 'form', 'extended' => false, 'modal' => false, 'button' => 'Submit', 'package' => null])
@php
    $id = fn (string $field) => "{$uid}-{$field}";
    $active = old('uid') === $uid;
    $value = fn (string $field, $default = '') => $active ? old($field, $default) : $default;
@endphp
<form method="post" action="{{ route('enquiry.store') }}" {{ $attributes->class('text-left') }}>
    @csrf
    <input type="hidden" name="uid" value="{{ $uid }}">
    <input type="hidden" name="form_name" value="{{ $form }}" @if ($modal) :value="form" @endif>
    @if ($modal)
        <input type="hidden" name="package_id" :value="packageId">
        <input type="hidden" name="package_name" :value="packageName">
    @endif
    @if ($package)
        <input type="hidden" name="package_id" value="{{ $package->id }}">
        <input type="hidden" name="package_name" value="{{ $package->title }}">
    @endif
    {{ $slot }}

    @if ($active && session('enquiry_unavailable'))
        <p class="mb-3 rounded border border-urgent bg-white p-3 font-ui text-sm text-urgent" role="alert">
            Online enquiries are not connected yet, so nothing was sent. Please call
            <a class="underline" href="{{ site()->telHref() }}">{{ site('phone') }}</a> or email
            <a class="underline" href="mailto:{{ site('email') }}">{{ site('email') }}</a>.
        </p>
    @endif

    {{-- Honeypot: hidden from people, tempting to bots. --}}
    <div class="absolute -left-[9999px]" aria-hidden="true">
        <label for="{{ $id('website') }}">Leave this field empty</label>
        <input id="{{ $id('website') }}" type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid gap-3 sm:grid-cols-2">
        <x-form.field label="First name" :for="$id('first_name')" name="first_name" required>
            <input class="field" id="{{ $id('first_name') }}" name="first_name" value="{{ $value('first_name') }}" autocomplete="given-name" maxlength="80" required>
        </x-form.field>
        <x-form.field label="Last name" :for="$id('last_name')" name="last_name" required>
            <input class="field" id="{{ $id('last_name') }}" name="last_name" value="{{ $value('last_name') }}" autocomplete="family-name" maxlength="80" required>
        </x-form.field>
        <x-form.field label="Email" :for="$id('email')" name="email" required class="sm:col-span-2">
            <input class="field" id="{{ $id('email') }}" type="email" name="email" value="{{ $value('email') }}" autocomplete="email" maxlength="190" required>
        </x-form.field>
        <x-form.field label="Country code" :for="$id('country_code')" name="country_code" required>
            <select class="field" id="{{ $id('country_code') }}" name="country_code" autocomplete="country" required>
                @foreach (config('site.country_codes') as $iso => [$label])
                    <option value="{{ $iso }}" @selected($value('country_code', 'US') === $iso)>{{ $label }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field label="Phone" :for="$id('phone')" name="phone" required>
            <input class="field" id="{{ $id('phone') }}" type="tel" name="phone" value="{{ $value('phone') }}" autocomplete="tel-national" inputmode="tel" maxlength="30" required>
        </x-form.field>

        @if ($extended)
            <x-form.field label="Time of year" :for="$id('time_of_year')" name="time_of_year">
                <select class="field" id="{{ $id('time_of_year') }}" name="time_of_year">
                    <option value="">Please select...</option>
                    @foreach (config('site.seasons') as $season)
                        <option @selected($value('time_of_year') === $season)>{{ $season }}</option>
                    @endforeach
                </select>
            </x-form.field>
            @foreach (['group_size' => 'People in your group', 'nights' => 'Nights'] as $field => $label)
                <x-form.field :label="$label" :for="$id($field)" :name="$field">
                    <select class="field" id="{{ $id($field) }}" name="{{ $field }}">
                        <option value="">Please select...</option>
                        @foreach ([...range(1, 20), '21+'] as $number)
                            <option @selected($value($field) == $number)>{{ $number }}</option>
                        @endforeach
                    </select>
                </x-form.field>
            @endforeach
        @endif

        <x-form.field label="Preferred travel date (approx.)" :for="$id('travel_date')" name="travel_date">
            <input class="field" id="{{ $id('travel_date') }}" type="date" name="travel_date" value="{{ $value('travel_date') }}" min="{{ now()->toDateString() }}">
        </x-form.field>
        <x-form.field label="Would you like a second quote from a partner?" :for="$id('second_quote')" name="second_quote" class="sm:col-span-2">
            <select class="field" id="{{ $id('second_quote') }}" name="second_quote">
                <option value="">Please select...</option>
                @foreach (config('site.second_quote_options') as $option)
                    <option @selected($value('second_quote') === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </x-form.field>
        <x-form.field label="Special request" :for="$id('special_request')" name="special_request" class="sm:col-span-2">
            <textarea class="field" id="{{ $id('special_request') }}" name="special_request" rows="3" maxlength="3000">{{ $value('special_request') }}</textarea>
        </x-form.field>
    </div>

    <div class="mt-4 flex items-start gap-3">
        <input class="mt-0.5 size-5 shrink-0 accent-brand" id="{{ $id('consent') }}" type="checkbox" name="consent" value="1" required>
        <label for="{{ $id('consent') }}" class="font-ui text-xs leading-5 text-ink">{{ \App\Support\Consent::html() }}</label>
    </div>

    <x-button type="submit" class="mt-4 w-full">{{ $button }}</x-button>
</form>

{{-- A labelled form control with its inline error. Pass the control as the slot. --}}
@props(['label', 'for', 'name', 'required' => false, 'show' => true])
<div {{ $attributes }}>
    <label for="{{ $for }}" class="field-label mb-1 block font-ui text-sm font-medium text-ink">
        {{ $label }}@if ($required) <span class="text-urgent" aria-hidden="true">*</span>@endif
    </label>
    {{ $slot }}
    @if ($show)
        @error($name)
            <p id="{{ $for }}-error" class="mt-1 font-ui text-sm text-urgent">{{ $message }}</p>
        @enderror
    @endif
</div>

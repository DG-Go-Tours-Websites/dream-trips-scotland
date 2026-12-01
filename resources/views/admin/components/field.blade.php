{{--
    One labelled admin control.
    <x-admin::field name="title" label="Title" :value="$model->title" required />
    type: text | email | url | number | date | datetime-local | password | textarea | checkbox | select | richtext | media
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => [], 'help' => null, 'required' => false, 'rows' => 3])
@php
    // "sections[3][data][title]" -> "sections.3.data.title" for old input and errors.
    $dot = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $id = 'f-'.str_replace('.', '-', $dot);
    $current = $type === 'password' ? '' : old($dot, $value);
    $invalid = $errors->has($dot);
@endphp
<div {{ $attributes }}>
    @if ($type === 'checkbox')
        <label class="flex items-start gap-2">
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" class="mt-0.5 size-4" id="{{ $id }}" name="{{ $name }}" value="1" @checked($current)>
            <span class="font-semibold">{{ $label }}</span>
        </label>
    @elseif ($type === 'media')
        <span class="label">{{ $label }}</span>
        <x-admin::media :name="$name" :value="$current" />
    @else
        <label class="label" for="{{ $id }}">{{ $label }}@if ($required) <span class="text-danger" aria-hidden="true">*</span>@endif</label>
        @if ($type === 'textarea')
            <textarea class="input" id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) @if ($invalid) aria-invalid="true" @endif>{{ $current }}</textarea>
        @elseif ($type === 'select')
            <select class="input" id="{{ $id }}" name="{{ $name }}" @required($required) @if ($invalid) aria-invalid="true" @endif>
                @foreach ($options as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
                @endforeach
            </select>
        @elseif ($type === 'richtext')
            <x-admin::rich-text :id="$id" :name="$name" :value="$current" />
        @else
            <input class="input" id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" @required($required)
                   @if ($type === 'number') min="0" step="1" @endif @if ($type === 'password') autocomplete="new-password" @endif
                   @if ($invalid) aria-invalid="true" @endif>
        @endif
    @endif
    @if ($help)
        <p class="mt-1 text-xs text-slate-500">{{ $help }}</p>
    @endif
    @error($dot)
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

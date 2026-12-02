{{--
    One piece of a section's wording, drawn according to what it holds. Includes itself
    for groups and lists. Variables: $name (input name), $key, $value.
--}}
@php
    $label = \Illuminate\Support\Str::headline($key);
    $labels = ['text_mobile' => 'Text on phones', 'hide_on_mobile' => 'Hide on phones', 'highlight' => 'Highlighted part of the heading', 'badge_icon' => 'Badge icon', 'video_id' => 'YouTube video id', 'ask' => 'Question button', 'more' => '"More" button'];
    $label = $labels[$key] ?? $label;
    $dot = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $id = 's-'.str_replace('.', '-', $dot);
@endphp
@if (is_array($value) && array_is_list($value))
    <fieldset class="rounded-md border border-slate-200 p-3" data-list="{{ $name }}">
        <legend class="px-1 font-semibold">{{ $label }}</legend>
        <div data-items class="space-y-3">
            @foreach ($value as $i => $entry)
                <div class="rounded-md bg-slate-50 p-3" data-item="{{ $i }}">
                    <div class="space-y-3">
                        @if (is_array($entry))
                            @foreach ($entry as $childKey => $child)
                                @include('admin.pages.value', ['name' => "{$name}[{$i}][{$childKey}]", 'key' => $childKey, 'value' => $child])
                            @endforeach
                        @else
                            @include('admin.pages.value', ['name' => "{$name}[{$i}]", 'key' => \Illuminate\Support\Str::singular($key), 'value' => $entry])
                        @endif
                    </div>
                    <div class="mt-2 flex gap-2">
                        <button type="button" class="btn btn-small" data-item-up aria-label="Move entry up">↑</button>
                        <button type="button" class="btn btn-small" data-item-down aria-label="Move entry down">↓</button>
                        <button type="button" class="btn btn-small btn-danger" data-item-remove>Remove</button>
                    </div>
                </div>
            @endforeach
        </div>
        @if ($value)<button type="button" class="btn btn-small mt-3" data-list-add>Add entry</button>@endif
    </fieldset>
@elseif (is_array($value))
    <fieldset class="space-y-3 rounded-md border border-slate-200 p-3">
        <legend class="px-1 font-semibold">{{ $label }}</legend>
        @foreach ($value as $childKey => $child)
            @include('admin.pages.value', ['name' => "{$name}[{$childKey}]", 'key' => $childKey, 'value' => $child])
        @endforeach
    </fieldset>
@elseif (in_array($key, \App\Admin\SectionData::LOCKED, true))
    {{-- Layout settings are not editable. --}}
@elseif (\App\Admin\SectionData::isImage($key))
    <div><span class="label">{{ $label }}</span><x-admin::media :name="$name" :value="$value" /></div>
@elseif (is_bool($value))
    <x-admin::field :name="$name" :label="$label" type="checkbox" :value="$value" />
@elseif ($key === 'icon' || $key === 'badge_icon')
    <x-admin::field :name="$name" :label="$label" type="select" :value="$value" :options="array_combine(\App\Support\Icons::names(), \App\Support\Icons::names())" />
@else
    @php $long = mb_strlen((string) $value) > 70 || in_array($key, ['text', 'quote', 'paragraph', 'text_mobile'], true); @endphp
    <x-admin::field :name="$name" :label="$label" :type="$long ? 'textarea' : (is_int($value) ? 'number' : 'text')" :value="$value" :rows="mb_strlen((string) $value) > 300 ? 6 : 3" />
@endif

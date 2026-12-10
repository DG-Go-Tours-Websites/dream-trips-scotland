@php $empty = '<span class="text-slate-400">(empty)</span>'; @endphp
<x-admin::layout title="Restore a version">
    <x-slot:actions><a class="btn" href="{{ route('admin.history') }}">Back to History</a></x-slot:actions>

    <p class="mb-4 text-slate-600">
        <span class="font-semibold">{{ $entry->subject_type }}: {{ $entry->subject_label }}</span>.
        Change made by {{ $entry->user_name }} on {{ $entry->created_at->format('j M Y, H:i') }} (UTC).
    </p>

    @if (count($versions) > 1)
        <div class="mb-4 flex flex-wrap gap-2">
            @foreach (['before' => 'As it was before this change', 'after' => 'As it was after this change'] as $key => $label)
                <a class="btn {{ $version === $key ? 'btn-primary' : '' }}" href="{{ route('admin.history.compare', [$entry, 'version' => $key]) }}">{{ $label }}</a>
            @endforeach
        </div>
    @endif

    @if ($plan['problem'])
        <p class="rounded-md border border-red-300 bg-red-50 px-4 py-3 text-red-900" role="alert">{{ $plan['problem'] }}</p>
    @else
        @if ($plan['trashed'])
            <p class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900">This item is in the Trash. Restoring brings it back.</p>
        @endif
        @foreach ($plan['warnings'] as $warning)
            <p class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900" role="alert">{{ $warning }}</p>
        @endforeach

        @if (! $plan['fields'] && ! $plan['trashed'])
            <p class="card">Nothing to restore: the item is already the same as this version.</p>
        @else
            <form method="post" action="{{ route('admin.history.restore', $entry) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="version" value="{{ $version }}">

                @if ($plan['fields'])
                    <div class="card table-wrap">
                        <table class="table">
                            <thead><tr><th>Restore</th><th>Field</th><th>Now</th><th>Version to restore</th></tr></thead>
                            <tbody>
                                @foreach ($plan['fields'] as $key => $field)
                                    <tr class="align-top">
                                        <td><input type="checkbox" class="size-4" name="fields[]" value="{{ $key }}" id="field-{{ $loop->index }}" checked></td>
                                        <td class="font-medium"><label for="field-{{ $loop->index }}">{{ $field['label'] }}</label></td>
                                        <td class="max-w-[420px] whitespace-pre-line break-words bg-red-50/60 text-sm">{!! $field['current'] === null ? $empty : e($field['current']) !!}</td>
                                        <td class="max-w-[420px] whitespace-pre-line break-words bg-green-50/60 text-sm">{!! $field['version'] === null ? $empty : e($field['version']) !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="card space-y-3">
                    @if ($plan['slugTaken'])
                        <x-admin::field name="new_slug" label="New address" :help="'The address “'.$plan['slugTaken'].'” is now used by something else. Choose another.'" />
                    @endif
                    <label class="flex items-start gap-2"><input type="checkbox" class="mt-1 size-4" name="confirm" value="1" required>
                        <span>I want to replace the ticked fields with the version on the right. This can be undone from History.</span></label>
                    <button class="btn btn-primary" type="submit" data-confirm="Restore this version of “{{ $entry->subject_label }}”?">Restore this version</button>
                </div>
            </form>
        @endif
    @endif
</x-admin::layout>

<x-admin::layout :title="$config['label']">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.content.create', $type) }}">Add {{ $config['singular'] }}</a>
    </x-slot:actions>

    <form method="get" class="mb-4 flex gap-2">
        <label class="grow sm:max-w-sm"><span class="sr-only">Search</span><input class="input" type="search" name="q" value="{{ $search }}" placeholder="Search"></label>
        <button class="btn" type="submit">Search</button>
    </form>

    <div class="card table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>{{ ucfirst($config['singular']) }}</th>
                    @foreach ($config['columns'] as $label)<th>{{ $label }}</th>@endforeach
                    @if ($config['order'])<th>Order</th>@endif
                    <th><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    @php $name = \Illuminate\Support\Str::limit($record->{$config['title']}, 70); @endphp
                    <tr>
                        <td><a class="font-semibold text-brand underline" href="{{ route('admin.content.edit', [$type, $record->id]) }}">{{ $name }}</a></td>
                        @foreach ($config['columns'] as $column => $label)
                            @php $value = $record->{$column}; @endphp
                            <td>
                                @if (is_bool($value))
                                    <span @class(['badge', 'badge-green' => $value])>{{ $value ? 'Yes' : 'No' }}</span>
                                @elseif ($value instanceof \DateTimeInterface)
                                    {{ $value->format('j M Y') }}
                                @else
                                    {{ collect($config['fields'])->firstWhere('name', $column)['options'][$value] ?? $value }}
                                @endif
                            </td>
                        @endforeach
                        @if ($config['order'])
                            <td><x-admin::move :action="route('admin.content.move', [$type, $record->id])" :label="$name" /></td>
                        @endif
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a class="btn btn-small" href="{{ route('admin.content.edit', [$type, $record->id]) }}">Edit</a>
                                <form method="post" action="{{ route('admin.content.destroy', [$type, $record->id]) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete “{{ $name }}”? This cannot be undone.">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">Nothing here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $records->links() }}</div>
</x-admin::layout>

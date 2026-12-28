@php $editing = $record->exists; @endphp
<x-admin::layout :title="($editing ? 'Edit ' : 'Add ').$config['singular']">
    <x-slot:actions>
        <a class="btn" href="{{ route('admin.content.index', $type) }}">Back to list</a>
    </x-slot:actions>

    <form method="post" action="{{ $editing ? route('admin.content.update', [$type, $record->id]) : route('admin.content.store', $type) }}" class="card space-y-4" data-draft>
        @csrf
        @if ($editing) @method('PUT') @endif

        @foreach ($config['fields'] as $field)
            @php
                $value = $record->{$field['name']};
                $value = $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value;
                $locked = $editing && ($field['locked'] ?? false);
            @endphp
            @if ($locked)
                <div><span class="label">{{ $field['label'] }}</span><p>{{ $value }}</p></div>
            @else
                <x-admin::field :name="$field['name']" :label="$field['label']" :type="$field['type'] === 'slug' ? 'text' : $field['type']"
                                :value="$value" :options="$field['options'] ?? []" :help="$field['help'] ?? null" :required="$field['required'] ?? false" />
            @endif
        @endforeach

        <button class="btn btn-primary" type="submit">Save</button>
    </form>
</x-admin::layout>

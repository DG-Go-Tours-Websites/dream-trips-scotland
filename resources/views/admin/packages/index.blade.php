<x-admin::layout title="Packages">
    <x-slot:actions><a class="btn btn-primary" href="{{ route('admin.packages.create') }}">Add package</a></x-slot:actions>

    <form method="get" class="mb-4 flex flex-wrap gap-2">
        <label class="grow sm:max-w-sm"><span class="sr-only">Search</span><input class="input" type="search" name="q" value="{{ $search }}" placeholder="Search titles"></label>
        <label><span class="sr-only">Tour type</span>
            <select class="input" name="type">
                <option value="">All tour types</option>
                @foreach ($types as $option)<option value="{{ $option->id }}" @selected($type === (string) $option->id)>{{ $option->name }}</option>@endforeach
                <option value="none" @selected($type === 'none')>No tour type</option>
            </select>
        </label>
        <button class="btn" type="submit">Filter</button>
    </form>

    <div class="card table-wrap">
        <p class="mb-2 text-sm text-slate-600">{{ $packages->total() }} package(s). The arrows change the order within a tour type.</p>
        <table class="table">
            <thead><tr><th>Package</th><th>Tour type</th><th>Price</th><th>Published</th><th>Home page</th><th>Order</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td>
                            <a class="font-semibold text-brand underline" href="{{ route('admin.packages.edit', $package) }}">{{ $package->title }}</a>
                            @if ($package->offer_ends_at?->isPast())<span class="badge badge-amber ml-1">Offer ended</span>@endif
                        </td>
                        <td>{{ $package->tourType?->name ?? '—' }}</td>
                        <td class="whitespace-nowrap">{{ $package->price ? '$'.number_format($package->price) : '—' }}</td>
                        @foreach (['is_published' => ['Published', 'Hidden', 'publishing'], 'is_featured' => ['Shown', 'No', 'home page display']] as $field => [$on, $off, $what])
                            <td>
                                <form method="post" action="{{ route('admin.packages.toggle', $package) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" name="field" value="{{ $field }}" @class(['badge', 'badge-green' => $package->{$field}]) aria-label="{{ $package->{$field} ? $on : $off }}: change {{ $what }} for {{ $package->title }}">{{ $package->{$field} ? $on : $off }}</button>
                                </form>
                            </td>
                        @endforeach
                        <td><x-admin::move :action="route('admin.packages.move', $package)" :label="$package->title" /></td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a class="btn btn-small btn-primary" href="{{ route('admin.packages.edit', $package) }}" aria-label="Edit {{ $package->title }}">Edit</a>
                                <a class="btn btn-small" href="{{ route('packages.show', $package) }}" target="_blank" rel="noopener">View</a>
                                <form method="post" action="{{ route('admin.packages.duplicate', $package) }}">@csrf<button class="btn btn-small" type="submit">Duplicate</button></form>
                                <form method="post" action="{{ route('admin.packages.destroy', $package) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete “{{ $package->title }}”? This cannot be undone.">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No packages match.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $packages->links() }}</div>
</x-admin::layout>

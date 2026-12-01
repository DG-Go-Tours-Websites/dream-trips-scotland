<x-admin::layout title="Admin users">
    <x-slot:actions><a class="btn btn-primary" href="{{ route('admin.users.create') }}">Add user</a></x-slot:actions>

    <div class="card table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Last signed in (UTC)</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }} @if ($user->is(auth()->user()))<span class="badge badge-blue">You</span>@endif</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->last_login_at?->format('j M Y, H:i') ?? 'Never' }}</td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a class="btn btn-small" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                @if (! $user->is(auth()->user()) && $users->count() > 1)
                                    <form method="post" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete the account for {{ $user->email }}?">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin::layout>

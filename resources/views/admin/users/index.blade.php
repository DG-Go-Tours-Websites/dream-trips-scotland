<x-admin::layout title="Admin users">
    <x-slot:actions><a class="btn btn-primary" href="{{ route('admin.users.create') }}">Add user</a></x-slot:actions>

    <div class="card table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Sign-in security</th><th>Last signed in (UTC)</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }} @if ($user->is(auth()->user()))<span class="badge badge-blue">You</span>@endif</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ \App\Models\AdminUser::ROLES[$user->role] ?? $user->role }}</td>
                        <td>
                            @if ($user->hasTwoFactor())<span class="badge badge-green">Authenticator app</span>@endif
                            @if ($user->passkeys->isNotEmpty())<span class="badge badge-green">{{ $user->passkeys->count() }} {{ Str::plural('passkey', $user->passkeys->count()) }}</span>@endif
                            @unless ($user->hasTwoFactor() || $user->passkeys->isNotEmpty())<span class="badge badge-amber">Password only</span>@endunless
                        </td>
                        <td>{{ $user->last_login_at?->format('j M Y, H:i') ?? 'Never' }}</td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a class="btn btn-small" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                @if (! $user->is(auth()->user()) && ($user->hasTwoFactor() || $user->passkeys->isNotEmpty()))
                                    <form method="post" action="{{ route('admin.users.reset-security', $user) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-small" type="submit" data-confirm="Remove the authenticator app and passkeys for {{ $user->email }}? They will sign in with their password only until they set them up again.">Reset 2-step</button>
                                    </form>
                                @endif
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

@php $editing = $user->exists; @endphp
<x-admin::layout :title="$editing ? 'Edit user' : 'Add user'">
    <x-slot:actions><a class="btn" href="{{ route('admin.users.index') }}">Back to users</a></x-slot:actions>

    <form method="post" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card max-w-lg space-y-4" data-draft>
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-admin::field name="name" label="Name" :value="$user->name" required />
        <x-admin::field name="email" label="Email" type="email" :value="$user->email" required />
        @if (! $user->is(auth()->user()))
            <x-admin::field name="role" label="Role" type="select" :value="$user->role" :options="\App\Models\AdminUser::ROLES" help="Only Admins can restore from History or the Trash, delete permanently and manage accounts." />
        @endif
        <x-admin::field name="password" :label="$editing ? 'New password' : 'Password'" type="password" :required="! $editing"
                        :help="'At least 12 characters.'.($editing ? ' Leave blank to keep the current one.' : '')" />
        <x-admin::field name="password_confirmation" label="Repeat the password" type="password" :required="! $editing" />
        <button class="btn btn-primary" type="submit">Save</button>
    </form>
</x-admin::layout>

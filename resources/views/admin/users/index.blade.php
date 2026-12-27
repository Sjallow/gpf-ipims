@extends('layouts.app')

@section('title', 'User Management')
@section('breadcrumb', 'Administration / User Management')
@section('page-title', 'User Management')
@section('page-description', 'Super Administrator user creation, role assignment and account deletion.')

@section('content')
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#10243A]">Create user</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input id="password" name="password" type="password" required minlength="8" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <fieldset>
                    <legend class="mb-2 text-sm font-semibold text-slate-700">Assign roles</legend>
                    <div class="max-h-52 space-y-2 overflow-y-auto rounded-lg border border-slate-300 p-3">
                        @foreach ($roles as $role)
                            <label class="flex items-start gap-2 text-sm">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="mt-1" @checked(in_array($role->id, old('roles', [])))>
                                <span>{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('roles') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </fieldset>
                <button type="submit" class="w-full rounded-lg bg-[#10243A] px-4 py-3 text-sm font-semibold text-white">Create user and assign roles</button>
            </form>
        </section>

        <section class="min-w-0 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-lg font-bold text-[#10243A]">System users</h2>
                <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                    <div class="w-full sm:w-72">
                        <label for="system-user-select" class="sr-only">Select a system user</label>
                        <select id="system-user-select" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                            <option value="">All users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-full sm:w-56">
                        <label for="system-role-select" class="sr-only">Select a role</label>
                        <select id="system-role-select" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                            <option value="">All roles</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3 font-semibold">User</th>
                            <th class="px-6 py-3 font-semibold">Roles</th>
                            <th class="px-6 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr data-system-user-id="{{ $user->id }}" data-system-user-role-ids="{{ $user->roles->pluck('id')->implode(',') }}">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#10243A]">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($user->roles->isEmpty())
                                        <span class="text-xs text-slate-400">No roles assigned</span>
                                    @else
                                        <div class="flex max-w-md flex-wrap gap-1.5">
                                            @foreach ($user->roles as $role)
                                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                                    {{ $role->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                    <details class="mt-2">
                                        <summary class="cursor-pointer text-xs font-semibold text-[#10243A]">Manage roles</summary>
                                        <form method="POST" action="{{ route('admin.users.roles.update', $user) }}" class="mt-2 space-y-2">
                                            @csrf
                                            @method('PUT')
                                            <div class="flex max-w-md flex-wrap gap-x-4 gap-y-2">
                                                @foreach ($roles as $role)
                                                    <label class="inline-flex items-center gap-1.5 text-xs">
                                                        <input type="checkbox" name="roles[]" value="{{ $role->id }}" @checked($user->roles->contains('id', $role->id))>
                                                        {{ $role->name }}
                                                    </label>
                                                @endforeach
                                            </div>
                                            <button type="submit" class="rounded border border-[#10243A] px-3 py-1.5 text-xs font-semibold text-[#10243A]">Update roles</button>
                                        </form>
                                    </details>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-red-700 px-3 py-2 text-xs font-semibold text-white">Delete</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Protected</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userSelect = document.getElementById('system-user-select');
            const roleSelect = document.getElementById('system-role-select');
            const userRows = document.querySelectorAll('[data-system-user-id]');

            const filterUsers = () => {
                userRows.forEach((row) => {
                    const matchesUser = userSelect.value === '' || row.dataset.systemUserId === userSelect.value;
                    const roleIds = row.dataset.systemUserRoleIds.split(',').filter(Boolean);
                    const matchesRole = roleSelect.value === '' || roleIds.includes(roleSelect.value);

                    row.hidden = !(matchesUser && matchesRole);
                });
            };

            userSelect?.addEventListener('change', filterUsers);
            roleSelect?.addEventListener('change', filterUsers);
        });
    </script>
@endpush

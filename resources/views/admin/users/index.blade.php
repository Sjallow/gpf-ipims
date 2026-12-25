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
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-[#10243A]">System users</h2>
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
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#10243A]">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.users.roles.update', $user) }}" class="space-y-2">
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

@extends('layouts.app')

@section('title', 'Police Posts Management')
@section('breadcrumb', 'Police Posts')
@section('page-title', 'Police Posts Management')
@section('page-description', 'Manage police posts and their organisational locations across The Gambia.')

@section('content')

<div class="space-y-6">

@if (session('success'))
    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Page heading --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <h2 class="text-lg font-bold text-[#10243A]">
            Registered Police Posts
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Total records: {{ $posts->total() }}
        </p>
    </div>

    @if (auth()->user()->hasPermission('police_posts.create'))
        <a href="{{ route('admin.police-posts.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-[#10243A] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
            + Register Police Post
        </a>
    @endif

</div>

{{-- Police Posts table --}}
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="overflow-x-auto">

        <table class="w-full min-w-[1100px] text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-4">#</th>
                    <th class="px-5 py-4">Police Post</th>
                    <th class="px-5 py-4">Code</th>
                    <th class="px-5 py-4">Police Station</th>
                    <th class="px-5 py-4">Division</th>
                    <th class="px-5 py-4">Region</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="min-w-[190px] px-5 py-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($posts as $post)

                    <tr class="transition hover:bg-slate-50">

                        <td class="px-5 py-5 text-slate-500">
                            {{ $posts->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-5">
                            <div class="font-semibold text-slate-800">
                                {{ $post->name }}
                            </div>

                            <div class="mt-1 text-xs text-slate-500">
                                {{ $post->address ?: 'No address recorded' }}
                            </div>
                        </td>

                        <td class="px-5 py-5 font-mono text-xs text-slate-600">
                            {{ $post->code }}
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                            {{ $post->policeStation->name ?? '—' }}
                        </td>

                        <td class="px-5 py-5 text-slate-600">
                            {{ $post->policeStation->division->name ?? '—' }}
                        </td>

                        <td class="px-5 py-5 text-slate-600">
                            {{ $post->policeStation->division->region->name ?? '—' }}
                        </td>

                        <td class="px-5 py-5">
                            @if ($post->status === 'active')
                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        {{-- Action buttons --}}
                        <td class="px-5 py-5">

                            <div class="grid grid-cols-2 gap-2">

                                @if (auth()->user()->hasPermission('police_posts.view'))
                                    <a href="{{ route('admin.police-posts.show', $post) }}"
                                       class="inline-flex min-w-[65px] items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:border-blue-400 hover:bg-blue-100">
                                        View
                                    </a>
                                @endif

                                @if (auth()->user()->hasPermission('police_posts.update'))
                                    <a href="{{ route('admin.police-posts.edit', $post) }}"
                                       class="inline-flex min-w-[65px] items-center justify-center rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:border-amber-400 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.police-posts.status', $post) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to {{ $post->status === 'active' ? 'deactivate' : 'activate' }} this Police Post?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="inline-flex min-w-[100px] items-center justify-center rounded-lg border px-3 py-2 text-xs font-semibold transition
                                                {{ $post->status === 'active'
                                                    ? 'border-red-200 bg-red-50 text-red-700 hover:border-red-400 hover:bg-red-100'
                                                    : 'border-green-200 bg-green-50 text-green-700 hover:border-green-400 hover:bg-green-100' }}">
                                            {{ $post->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif

                                @if (auth()->user()->hasPermission('police_posts.delete'))
                                    <button type="button"
                                            onclick="document.getElementById('delete-post-{{ $post->id }}').showModal()"
                                            class="inline-flex min-w-[65px] items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:border-red-400 hover:bg-red-100">
                                        Delete
                                    </button>
                                @endif

                            </div>

                        </td>

                    </tr>

                    {{-- Delete confirmation modal --}}
                    @if (auth()->user()->hasPermission('police_posts.delete'))
                        <dialog id="delete-post-{{ $post->id }}"
                                class="w-[calc(100%-2rem)] max-w-lg rounded-xl border border-slate-200 p-0 shadow-2xl backdrop:bg-slate-900/50">

                            <div class="border-b border-slate-200 px-6 py-5">
                                <h3 class="text-lg font-bold text-red-700">
                                    Delete Police Post
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    You are about to permanently delete this record.
                                </p>
                            </div>

                            <form action="{{ route('admin.police-posts.destroy', $post) }}"
                                  method="POST"
                                  class="space-y-5 p-6">

                                @csrf
                                @method('DELETE')

                                <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $post->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-600">
                                        Code: {{ $post->code }}
                                    </p>
                                </div>

                                <div>
                                    <label for="reason-{{ $post->id }}"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Reason for deletion
                                        <span class="text-red-600">*</span>
                                    </label>

                                    <textarea id="reason-{{ $post->id }}"
                                              name="reason"
                                              required
                                              minlength="10"
                                              maxlength="1000"
                                              rows="4"
                                              placeholder="Enter a clear reason for deleting this Police Post (minimum 10 characters)."
                                              class="w-full rounded-lg border border-slate-300 px-3 py-3 text-sm focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100"></textarea>

                                    <p class="mt-1 text-xs text-slate-500">
                                        This reason will be permanently recorded in the audit log.
                                    </p>
                                </div>

                                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">

                                    <button type="button"
                                            onclick="document.getElementById('delete-post-{{ $post->id }}').close()"
                                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                        Cancel
                                    </button>

                                    <button type="submit"
                                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                        Confirm Deletion
                                    </button>

                                </div>

                            </form>

                        </dialog>
                    @endif

                @empty

                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">

                            <div class="text-3xl text-slate-300">
                                ▤
                            </div>

                            <h3 class="mt-3 font-semibold text-slate-700">
                                No Police Posts Registered
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Registered police posts will appear here.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if ($posts->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">
            {{ $posts->links() }}
        </div>
    @endif

</div>

</div>

@endsection

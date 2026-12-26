@extends('layouts.app')

@section('title', 'Armory Management')
@section('page-title', 'Armory Management')
@section('page-description', 'Inventory, custody and transaction management for armory assets.')

@section('content')
    @if (session('success'))<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif

    <section class="theme-card mb-6 rounded-2xl p-6">
        <h2 class="font-bold text-[#10243A]">Register armory item</h2>
        <form method="POST" action="{{ route('piu.armory.items.store') }}" class="mt-4 grid gap-4 md:grid-cols-3">
            @csrf
            <div><label class="mb-1 block text-sm font-semibold">Asset number</label><input name="asset_number" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Item name</label><input name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Category</label><input name="category" required placeholder="Firearm, equipment..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Serial number</label><input name="serial_number" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Condition</label><select name="condition" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="serviceable">Serviceable</option><option value="needs_repair">Needs repair</option><option value="unserviceable">Unserviceable</option></select></div>
            <div><label class="mb-1 block text-sm font-semibold">Description</label><input name="description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div class="md:col-span-3"><button class="rounded-lg bg-[#10243A] px-4 py-2 text-sm font-semibold text-white">Register Item</button></div>
        </form>
    </section>

    <section class="theme-card overflow-hidden rounded-2xl">
        <div class="border-b border-slate-200 p-5"><h2 class="font-bold text-[#10243A]">Armory inventory</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Asset</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">Condition</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Current holder</th><th class="px-5 py-3">Transaction</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-5 py-3"><p class="font-semibold">{{ $item->name }}</p><p class="text-xs text-slate-500">{{ $item->asset_number }} · {{ $item->serial_number ?: 'No serial' }}</p></td>
                            <td class="px-5 py-3">{{ $item->category }}</td>
                            <td class="px-5 py-3">{{ str($item->condition)->headline() }}</td>
                            <td class="px-5 py-3">{{ str($item->status)->headline() }}</td>
                            <td class="px-5 py-3">{{ $item->holder ? $item->holder->name.' '.$item->holder->surname : '—' }}</td>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('piu.armory.transactions.store', $item) }}" class="flex flex-wrap gap-2">
                                    @csrf
                                    <select name="type" required class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs"><option value="issue">Issue</option><option value="return">Return</option><option value="maintenance">Maintenance</option></select>
                                    <select name="personnel_profile_id" class="max-w-44 rounded-lg border border-slate-300 px-2 py-1.5 text-xs"><option value="">No holder</option>@foreach ($personnelProfiles as $personnel)<option value="{{ $personnel->id }}">{{ $personnel->name }} {{ $personnel->surname }}</option>@endforeach</select>
                                    <button class="rounded-lg bg-blue-700 px-3 py-1.5 text-xs font-semibold text-white">Record</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No armory items registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())<div class="border-t p-4">{{ $items->links() }}</div>@endif
    </section>
@endsection

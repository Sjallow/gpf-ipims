<?php

namespace App\Http\Controllers;

use App\Models\ArmoryItem;
use App\Models\ArmoryTransaction;
use App\Models\PersonnelProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ArmoryController extends Controller
{
    public function index(): View
    {
        $items = ArmoryItem::with('holder')->latest()->paginate(15);
        $personnelProfiles = PersonnelProfile::orderBy('name')->get();

        return view('piu.armory.index', compact('items', 'personnelProfiles'));
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_number' => ['required', 'string', 'max:100', 'unique:armory_items,asset_number'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', 'string', 'in:serviceable,needs_repair,unserviceable'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);
        $validated['created_by'] = $request->user()->id;
        $validated['updated_by'] = $request->user()->id;
        ArmoryItem::create($validated);

        return back()->with('success', 'Armory item registered.');
    }

    public function storeTransaction(Request $request, ArmoryItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:issue,return,maintenance'],
            'personnel_profile_id' => ['nullable', 'integer', 'exists:personnel_profiles,id'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);
        abort_if($validated['type'] === 'issue' && empty($validated['personnel_profile_id']), 422, 'A holder is required when issuing an item.');

        DB::transaction(function () use ($request, $item, $validated) {
            ArmoryTransaction::create([
                'armory_item_id' => $item->id,
                'personnel_profile_id' => $validated['personnel_profile_id'] ?? null,
                'type' => $validated['type'],
                'transaction_at' => now(),
                'notes' => $validated['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            $item->update([
                'status' => match ($validated['type']) {
                    'issue' => 'issued',
                    'maintenance' => 'maintenance',
                    default => 'available',
                },
                'current_holder_id' => $validated['type'] === 'issue'
                    ? $validated['personnel_profile_id']
                    : null,
                'updated_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Armory transaction recorded.');
    }
}

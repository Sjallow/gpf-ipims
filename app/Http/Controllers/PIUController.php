<?php

namespace App\Http\Controllers;

use App\Models\PiuCompany;
use App\Models\PiuDutyPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PIUController extends Controller
{
    public function headquarters(): View
    {
        $companies = PiuCompany::where('is_active', true)->orderBy('rotation_order')->get();
        $currentDuty = PiuDutyPeriod::with('company')
            ->where('status', 'on_duty')
            ->latest('starts_at')
            ->first();
        $dutyHistory = PiuDutyPeriod::with('company')
            ->latest('starts_at')
            ->limit(8)
            ->get();

        return view('piu.headquarters', compact('companies', 'currentDuty', 'dutyHistory'));
    }

    public function exchangeDuty(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'handover_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $companies = PiuCompany::where('is_active', true)->orderBy('rotation_order')->get();

            if ($companies->isEmpty()) {
                abort(422, 'No active PIU companies are configured.');
            }

            $currentDuty = PiuDutyPeriod::where('status', 'on_duty')->latest('starts_at')->lockForUpdate()->first();

            if ($currentDuty) {
                $currentDuty->update([
                    'status' => 'completed',
                    'handover_notes' => $validated['handover_notes'] ?? null,
                    'handed_over_by' => $request->user()->id,
                    'handed_over_at' => now(),
                ]);

                $currentIndex = $companies->search(fn (PiuCompany $company) => $company->id === $currentDuty->company_id);
                $nextCompany = $currentIndex === false
                    ? $companies->first()
                    : $companies->get(($currentIndex + 1) % $companies->count());
            } else {
                $nextCompany = $companies->first();
            }

            PiuDutyPeriod::create([
                'company_id' => $nextCompany->id,
                'duty_type' => $this->dutyTypeFor($nextCompany),
                'starts_at' => now(),
                'ends_at' => now()->addHours(24),
                'status' => 'on_duty',
                'created_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('piu.headquarters')->with('piu_action', '24-hour duty exchange completed.');
    }

    private function dutyTypeFor(PiuCompany $company): string
    {
        return match (strtolower($company->code)) {
            'vip' => 'VIP protection',
            'alpha' => 'Daily piquet and guard-post',
            default => 'Regular PIU duty',
        };
    }

    public function adminDashboard(): View
    {
        return view('piu.admin-dashboard');
    }

    public function clerkOffice(): View
    {
        return view('piu.clerk-office');
    }

    public function acu(): View
    {
        return view('piu.unit', [
            'title' => 'AntiCrime Unit (ACU)',
            'description' => 'Police Intervention Unit anti-crime operations.',
        ]);
    }

    public function tsu(): View
    {
        return view('piu.unit', [
            'title' => 'Tourism Sector Unit (TSU)',
            'description' => 'Police Intervention Unit tourism sector operations.',
        ]);
    }

    public function base(): View
    {
        return view('piu.unit', [
            'title' => 'PIU Base',
            'description' => 'Police Intervention Unit base operations and support.',
        ]);
    }
}

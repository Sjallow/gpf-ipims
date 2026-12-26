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
        return view('piu.unit-procedures', [
            'title' => 'AntiCrime Unit (ACU)',
            'description' => 'Police Intervention Unit anti-crime operations.',
            'operationLabel' => 'ACU Operations Procedure',
            'operationSteps' => [
                'Receive, validate and prioritize intelligence or an authorized operational task.',
                'Conduct risk assessment, identify the command authority and assign team roles.',
                'Brief personnel on legal authority, safety controls, communications and evidence handling.',
                'Deploy to the approved objective and report milestones through the designated command channel.',
                'Secure persons, scenes and exhibits according to approved procedure.',
                'Complete debriefing, operational reports and handover to the responsible office.',
            ],
            'patrolLabel' => 'ACU Patrol Procedure',
            'patrolSteps' => [
                'Confirm patrol area, shift, team composition and command contact.',
                'Conduct vehicle, radio and equipment checks before departure.',
                'Patrol assigned high-risk or intelligence-led locations and document observations.',
                'Use lawful, proportionate identification and stop-and-search procedures where applicable.',
                'Report suspicious activity, incidents and arrests immediately through the chain of command.',
                'Complete patrol log, fuel/equipment checks and end-of-shift handover.',
            ],
        ]);
    }

    public function tsu(): View
    {
        return view('piu.unit-procedures', [
            'title' => 'Tourism Sector Unit (TSU)',
            'description' => 'Police Intervention Unit tourism sector operations.',
            'operationLabel' => 'TSU Operations Procedure',
            'operationSteps' => [
                'Receive and assess tourism-sector incidents, requests or pre-authorized operational plans.',
                'Coordinate with tourism stakeholders and establish a communication and liaison plan.',
                'Brief teams on visitor-safety risks, vulnerable groups and cultural/sensitive-area considerations.',
                'Deploy personnel to the approved location and provide accurate public-facing assistance.',
                'Manage incidents, protect visitors and preserve scene and evidence requirements.',
                'Submit incident updates, stakeholder follow-up actions and the final operational report.',
            ],
            'patrolLabel' => 'TSU Patrol Procedure',
            'patrolSteps' => [
                'Verify patrol zone, shift, assigned personnel and key tourism-sector contacts.',
                'Check communications, first-aid equipment and visitor-assistance materials.',
                'Patrol hotels, resorts, beaches, attractions and visitor transport corridors.',
                'Provide professional visitor assistance and report safeguarding or crime concerns promptly.',
                'Maintain public reassurance and coordinate with local tourism and security personnel.',
                'Record patrol activity, incidents and unresolved actions in the end-of-shift handover.',
            ],
        ]);
    }

    public function base(): View
    {
        return view('piu.unit', [
            'title' => 'PIU Base',
            'description' => 'Police Intervention Unit base operations and support.',
        ]);
    }

    public function medicCenter(): View
    {
        return app(MedicController::class)->index();
    }

    public function armory(): View
    {
        return app(ArmoryController::class)->index();
    }

    public function logisticStore(): View
    {
        return view('piu.unit', [
            'title' => 'Logistic Store',
            'description' => 'Police Intervention Unit supplies, equipment and logistics records.',
        ]);
    }
}

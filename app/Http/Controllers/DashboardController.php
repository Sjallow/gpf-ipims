<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use App\Models\PolicePost;
use App\Models\PoliceStation;
use App\Models\Region;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        if (auth()->user()?->hasRole('operations_officer_clerk')) {
            return redirect()->route('operations.index');
        }

        $caseTable = $this->firstExistingTable(['cases', 'cid_cases', 'case_records']);
        $investigationTable = $this->firstExistingTable(['investigations', 'case_investigations']);

        $registeredCases = $caseTable
            ? DB::table($caseTable)->count()
            : $this->caseActivityCount();

        $pendingInvestigations = $investigationTable
            ? $this->countByStatuses($investigationTable, [
                'pending',
                'in_progress',
                'in progress',
                'investigation',
                'under_investigation',
                'under investigation',
                'open',
                'active',
                'pending review',
                'senior officer review',
                'commissioner recommendation',
            ])
            : ($caseTable ? $this->countByStatuses($caseTable, [
                'pending',
                'in_progress',
                'in progress',
                'investigation',
                'under_investigation',
                'under investigation',
                'open',
                'active',
                'pending review',
                'senior officer review',
                'commissioner recommendation',
            ]) : 0);

        $completedInvestigations = $investigationTable
            ? $this->countByStatuses($investigationTable, [
                'completed',
                'complete',
                'closed',
                'resolved',
                'final_disposition',
                'final disposition',
                'disposition',
            ])
            : ($caseTable ? $this->countByStatuses($caseTable, [
                'completed',
                'complete',
                'closed',
                'resolved',
                'final_disposition',
                'final disposition',
                'disposition',
            ]) : 0);

        $trafficIncidents = $this->countExistingTable(['traffic_incidents', 'incidents']);

        $institutionalSummary = [
            'Departments' => Department::count(),
            'Divisions' => Division::count(),
            'Police stations' => PoliceStation::count(),
            'Police posts' => PolicePost::count(),
            'Users' => User::count(),
        ];

        $departmentActivity = $this->departmentActivity();
        $crimeByRegion = Region::withCount('cases')
            ->where('status', 'active')
            ->orderByDesc('cases_count')
            ->get()
            ->filter(fn (Region $region) => $region->cases_count > 0)
            ->map(fn (Region $region) => [
                'name' => $region->name,
                'total' => (int) $region->cases_count,
            ])
            ->values()
            ->all();

        return view('dashboard', [
            'registeredCases' => $registeredCases,
            'pendingInvestigations' => $pendingInvestigations,
            'completedInvestigations' => $completedInvestigations,
            'trafficIncidents' => $trafficIncidents,
            'policeStations' => PoliceStation::count(),
            'institutionalSummary' => $institutionalSummary,
            'departmentActivity' => $departmentActivity,
            'crimeByRegion' => $crimeByRegion,
        ]);
    }

    private function firstExistingTable(array $tables): ?string
    {
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }

        return null;
    }

    private function countExistingTable(array $tables): int
    {
        $table = $this->firstExistingTable($tables);

        return $table ? DB::table($table)->count() : 0;
    }

    private function countByStatuses(string $table, array $statuses): int
    {
        $statusColumns = ['status', 'investigation_status', 'case_status'];

        foreach ($statusColumns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                continue;
            }

            return DB::table($table)
                ->whereIn(DB::raw("LOWER({$column})"), $statuses)
                ->count();
        }

        return 0;
    }

    private function caseActivityCount(): int
    {
        if (! Schema::hasTable('audit_logs')) {
            return 0;
        }

        return DB::table('audit_logs')
            ->where(function ($query) {
                $query->where('module', 'like', '%case%')
                    ->orWhere('module', 'like', '%cid%');
            })
            ->where('action', 'created')
            ->count();
    }

    private function departmentActivity(): array
    {
        if (! Schema::hasTable('audit_logs')) {
            return [];
        }

        return DB::table('audit_logs')
            ->selectRaw("COALESCE(module, 'Department') as label")
            ->selectRaw('COUNT(*) as total')
            ->where(function ($query) {
                $query->where('module', 'like', '%department%')
                    ->orWhere('module', 'like', 'departments');
            })
            ->groupBy('module')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'total' => (int) $row->total,
            ])
            ->all();
    }
}

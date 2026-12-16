<?php

namespace App\Http\Controllers\Admin;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Logbook;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function __invoke(): View
    {
        $regCounts = Registration::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $logbookCounts = Logbook::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $companies = Company::query()
            ->where('is_active', true)
            ->withActiveRegistrationsCount()
            ->orderBy('name')
            ->get();

        $totalQuota = (int) $companies->sum('quota');
        $usedQuota = (int) $companies->sum(fn (Company $c) => $c->usedQuota());

        $monitoredCollection = Registration::query()
            ->with(['student.user', 'company', 'academicMentor.user', 'companyMentor.user', 'logbooks', 'evaluations'])
            ->whereIn('status', [Registration::STATUS_APPROVED, Registration::STATUS_COMPLETED])
            ->latest()
            ->get()
            ->map(fn (Registration $reg) => $this->progressMonitor->monitor($reg));

        $completedScores = $monitoredCollection
            ->filter(fn (array $m) => $m['evaluation_summary']['is_complete'])
            ->pluck('evaluation_summary.final_score');

        $stats = [
            'total_students' => Student::count(),
            'active_students' => Student::whereHas('user', fn ($q) => $q->where('is_active', true))->count(),
            'total_companies' => $companies->count(),
            'total_quota' => $totalQuota,
            'used_quota' => $usedQuota,
            'remaining_quota' => max(0, $totalQuota - $usedQuota),
            'total_mentors' => Mentor::count(),
            'academic_mentors' => Mentor::where('type', Mentor::TYPE_ACADEMIC)->count(),
            'company_mentors' => Mentor::where('type', Mentor::TYPE_COMPANY)->count(),
            'reg_total' => (int) $regCounts->sum(),
            'reg_pending' => (int) ($regCounts[Registration::STATUS_PENDING] ?? 0),
            'reg_approved' => (int) ($regCounts[Registration::STATUS_APPROVED] ?? 0),
            'reg_rejected' => (int) ($regCounts[Registration::STATUS_REJECTED] ?? 0),
            'reg_completed' => (int) ($regCounts[Registration::STATUS_COMPLETED] ?? 0),
            'logbook_total' => (int) $logbookCounts->sum(),
            'logbook_approved' => (int) ($logbookCounts[Logbook::STATUS_APPROVED] ?? 0),
            'logbook_pending' => (int) ($logbookCounts[Logbook::STATUS_PENDING] ?? 0),
            'logbook_revision' => (int) ($logbookCounts[Logbook::STATUS_REVISION] ?? 0),
            'approved_hours' => round((float) Logbook::where('status', Logbook::STATUS_APPROVED)->sum('hours'), 1),
            'warning_count' => $monitoredCollection->where('has_logbook_warning', true)->count(),
            'completed_evaluations' => $completedScores->count(),
            'avg_final_score' => $completedScores->isNotEmpty() ? round((float) $completedScores->avg(), 2) : null,
            'avg_logbook_progress' => $monitoredCollection->isNotEmpty() ? round((float) $monitoredCollection->avg('approved_percentage'), 1) : 0.0,
        ];

        $companyUtilization = $companies->map(fn (Company $c) => [
            'name' => $c->name,
            'used' => $c->usedQuota(),
            'quota' => $c->quota,
            'pct' => $c->quota > 0 ? min(100, round(($c->usedQuota() / $c->quota) * 100, 1)) : 0,
        ]);

        // Sort active monitoring so warnings appear first
        $activeMonitoring = $monitoredCollection
            ->sortByDesc('has_logbook_warning')
            ->values()
            ->take(6);

        $recentRegistrations = Registration::with(['student.user', 'company'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'companyUtilization', 'activeMonitoring', 'recentRegistrations'));
    }
}

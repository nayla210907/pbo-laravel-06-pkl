<?php

namespace App\Http\Controllers\Admin;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function __construct(
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $companyId = (string) $request->input('company_id', '');
        $status = (string) $request->input('status', '');
        $warningOnly = $request->boolean('warning_only');

        $registrations = Registration::query()
            ->with(['student.user', 'company', 'academicMentor.user', 'companyMentor.user', 'logbooks', 'evaluations'])
            ->whereIn('status', [Registration::STATUS_APPROVED, Registration::STATUS_COMPLETED])
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('registration_code', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($s) => $s->where('nim', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->when($companyId !== '', fn ($q) => $q->where('company_id', (int) $companyId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $monitoringList = $registrations
            ->map(fn (Registration $reg) => $this->progressMonitor->monitor($reg))
            ->when($warningOnly, fn ($c) => $c->where('has_logbook_warning', true))
            ->sortByDesc('has_logbook_warning')
            ->values();

        $summary = [
            'total' => $monitoringList->count(),
            'warnings' => $monitoringList->where('has_logbook_warning', true)->count(),
            'avg_approval' => $monitoringList->isNotEmpty() ? round((float) $monitoringList->avg('approved_percentage'), 1) : 0.0,
            'unapproved_logbooks' => (int) $monitoringList->sum('unapproved_count'),
            'completed_evaluations' => $monitoringList->filter(fn ($m) => $m['evaluation_summary']['is_complete'])->count(),
        ];

        $companies = Company::query()->orderBy('name')->get();

        return view('admin.monitoring.index', compact('monitoringList', 'summary', 'companies', 'search', 'companyId', 'status', 'warningOnly'));
    }
}

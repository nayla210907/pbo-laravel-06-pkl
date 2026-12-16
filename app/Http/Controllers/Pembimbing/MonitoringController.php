<?php

namespace App\Http\Controllers\Pembimbing;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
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
        $mentor = $request->user()->mentor;
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');
        $warningOnly = $request->boolean('warning_only');

        $registrations = Registration::query()
            ->with(['student.user', 'company', 'academicMentor.user', 'companyMentor.user', 'logbooks', 'evaluations'])
            ->forMentor($mentor)
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('registration_code', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($s) => $s->where('nim', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $monitoringList = $registrations
            ->map(fn (Registration $reg) => $this->progressMonitor->monitor($reg))
            ->when($warningOnly, fn ($c) => $c->where('has_logbook_warning', true))
            ->sortByDesc('has_logbook_warning')
            ->values();

        return view('pembimbing.monitoring.index', compact('monitoringList', 'mentor', 'search', 'status', 'warningOnly'));
    }
}

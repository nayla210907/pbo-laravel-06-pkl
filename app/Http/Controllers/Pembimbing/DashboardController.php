<?php

namespace App\Http\Controllers\Pembimbing;

use App\Domain\PKL\Participants\ParticipantFactory;
use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function __invoke(Request $request): View
    {
        $user = $request->user()->loadMissing('mentor.company');
        $mentor = $user->mentor;
        $participant = $mentor ? ParticipantFactory::fromUser($user)->getProfileSummary() : null;

        $assignedRegistrations = $mentor
            ? Registration::with(['student.user', 'company', 'logbooks', 'evaluations'])
                ->forMentor($mentor)
                ->latest()
                ->get()
            : collect();

        $monitoringList = $assignedRegistrations
            ->map(fn (Registration $reg) => $this->progressMonitor->monitor($reg))
            ->sortByDesc('has_logbook_warning')
            ->values();

        $logbookCounts = $mentor
            ? Logbook::query()
                ->forMentor($mentor)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
            : collect();

        $pendingEvaluationsCount = $mentor
            ? $assignedRegistrations
                ->whereIn('status', [Registration::STATUS_APPROVED, Registration::STATUS_COMPLETED])
                ->filter(fn (Registration $reg) => $reg->evaluations->where('evaluator_type', $mentor->type)->isEmpty())
                ->count()
            : 0;

        $stats = [
            'assigned_total' => $assignedRegistrations->count(),
            'active_pkl' => $assignedRegistrations->where('status', Registration::STATUS_APPROVED)->count(),
            'completed_pkl' => $assignedRegistrations->where('status', Registration::STATUS_COMPLETED)->count(),
            'logbook_approved' => (int) ($logbookCounts[Logbook::STATUS_APPROVED] ?? 0),
            'logbook_pending' => (int) ($logbookCounts[Logbook::STATUS_PENDING] ?? 0),
            'logbook_revision' => (int) ($logbookCounts[Logbook::STATUS_REVISION] ?? 0),
            'warning_count' => $monitoringList->where('has_logbook_warning', true)->count(),
            'pending_evaluations' => $pendingEvaluationsCount,
            'avg_progress' => $monitoringList->isNotEmpty() ? round((float) $monitoringList->avg('approved_percentage'), 1) : 0.0,
        ];

        $pendingLogbooks = $mentor
            ? Logbook::with(['registration.student.user'])
                ->forMentor($mentor)
                ->where('status', Logbook::STATUS_PENDING)
                ->orderByDesc('activity_date')
                ->take(5)
                ->get()
            : collect();

        return view('pembimbing.dashboard', compact('mentor', 'participant', 'stats', 'monitoringList', 'pendingLogbooks'));
    }
}

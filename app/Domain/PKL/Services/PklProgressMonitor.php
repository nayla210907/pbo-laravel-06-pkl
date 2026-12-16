<?php

namespace App\Domain\PKL\Services;

use App\Domain\PKL\Contracts\MonitorableInterface;
use App\Domain\PKL\Evaluations\EvaluationDispatcher;
use App\Domain\PKL\Evaluations\GradePolicy;
use App\Domain\PKL\Traits\HasFormattedTimestamps;
use App\Domain\PKL\Traits\ValidatesScoreRange;
use App\Models\Logbook;
use App\Models\Registration;
use Carbon\Carbon;

/**
 * Core service powering the flagship "PKL Progress Monitoring" feature.
 */
class PklProgressMonitor implements MonitorableInterface
{
    use HasFormattedTimestamps;
    use ValidatesScoreRange;

    public const WARNING_THRESHOLD_DAYS = 3;

    public const CRITICAL_THRESHOLD_DAYS = 7;

    public function __construct(
        private readonly EvaluationDispatcher $dispatcher = new EvaluationDispatcher
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function monitor(Registration $registration): array
    {
        $registration->loadMissing([
            'student.user',
            'company',
            'academicMentor.user',
            'companyMentor.user',
            'logbooks',
            'evaluations',
        ]);

        $logbooks = $registration->logbooks;
        $target = max(1, (int) $registration->target_logbook_count);

        $approvedCount = $logbooks->where('status', Logbook::STATUS_APPROVED)->count();
        $pendingCount = $logbooks->where('status', Logbook::STATUS_PENDING)->count();
        $revisionCount = $logbooks->where('status', Logbook::STATUS_REVISION)->count();
        $unapprovedCount = $pendingCount + $revisionCount;
        $totalSubmitted = $logbooks->count();

        $approvedPercentage = min(100.0, round(($approvedCount / $target) * 100, 1));
        $submittedApprovalRate = $totalSubmitted > 0
            ? round(($approvedCount / $totalSubmitted) * 100, 1)
            : 0.0;

        $totalApprovedHours = round((float) $logbooks
            ->where('status', Logbook::STATUS_APPROVED)
            ->sum('hours'), 2);

        $latestLogbookDate = $logbooks->max('activity_date');
        $lastCarbon = $latestLogbookDate ? Carbon::parse($latestLogbookDate)->startOfDay() : null;
        $today = now()->startOfDay();

        $daysSinceLastLogbook = null;
        $hasLogbookWarning = false;
        $warningSeverity = 'none';
        $warningMessage = null;

        if ($registration->status === Registration::STATUS_APPROVED && $registration->start_date->lte($today)) {
            if ($lastCarbon !== null) {
                $daysSinceLastLogbook = (int) $lastCarbon->diffInDays($today);
                if ($daysSinceLastLogbook >= self::WARNING_THRESHOLD_DAYS) {
                    $hasLogbookWarning = true;
                    $warningSeverity = $daysSinceLastLogbook >= self::CRITICAL_THRESHOLD_DAYS ? 'critical' : 'warning';
                    $warningMessage = "Belum mengisi logbook selama {$daysSinceLastLogbook} hari sejak {$this->formatReadableDate($lastCarbon)}.";
                }
            } else {
                $daysSinceStart = (int) $registration->start_date->copy()->startOfDay()->diffInDays($today);
                $daysSinceLastLogbook = $daysSinceStart;
                if ($daysSinceStart >= self::WARNING_THRESHOLD_DAYS) {
                    $hasLogbookWarning = true;
                    $warningSeverity = $daysSinceStart >= self::CRITICAL_THRESHOLD_DAYS ? 'critical' : 'warning';
                    $warningMessage = "PKL telah berjalan {$daysSinceStart} hari namun belum ada logbook yang diisi.";
                }
            }
        }

        // Polymorphic conversion of Eloquent Evaluation models to Domain EvaluationInterface instances
        $domainEvaluations = [];
        foreach ($registration->evaluations as $evaluationModel) {
            $domainEvaluations[] = $this->dispatcher->build($evaluationModel);
        }

        $evaluationSummary = GradePolicy::summarize($domainEvaluations);

        [$stageLabel, $overallProgress] = $this->determineStageAndOverallProgress(
            $registration,
            $approvedPercentage,
            $evaluationSummary['is_complete']
        );

        return [
            'registration_id' => $registration->id,
            'registration_code' => $registration->registration_code,
            'status' => $registration->status,
            'student_name' => $registration->student->user->name,
            'student_nim' => $registration->student->nim,
            'company_name' => $registration->company->name,
            'period_label' => "{$this->formatReadableDate($registration->start_date)} - {$this->formatReadableDate($registration->end_date)}",
            'target_logbook_count' => $target,
            'total_submitted' => $totalSubmitted,
            'approved_count' => $approvedCount,
            'pending_count' => $pendingCount,
            'revision_count' => $revisionCount,
            'unapproved_count' => $unapprovedCount,
            'approved_percentage' => $approvedPercentage,
            'submitted_approval_rate' => $submittedApprovalRate,
            'total_approved_hours' => $totalApprovedHours,
            'last_logbook_date' => $lastCarbon?->toDateString(),
            'last_logbook_readable' => $this->formatReadableDate($lastCarbon),
            'days_since_last_logbook' => $daysSinceLastLogbook,
            'has_logbook_warning' => $hasLogbookWarning,
            'warning_severity' => $warningSeverity,
            'warning_message' => $warningMessage,
            'warning_rule' => 'Peringatan aktif apabila belum ada pengisian logbook selama '.self::WARNING_THRESHOLD_DAYS.' hari atau lebih (kritis jika ≥ '.self::CRITICAL_THRESHOLD_DAYS.' hari).',
            'academic_mentor_name' => $registration->academicMentor?->user?->name,
            'company_mentor_name' => $registration->companyMentor?->user?->name,
            'evaluation_summary' => $evaluationSummary,
            'stage_label' => $stageLabel,
            'overall_progress_percentage' => $overallProgress,
        ];
    }

    /**
     * @return array{0: string, 1: float}
     */
    private function determineStageAndOverallProgress(
        Registration $registration,
        float $approvedLogbookPercentage,
        bool $isEvaluationComplete
    ): array {
        if ($registration->status === Registration::STATUS_REJECTED) {
            return ['Ditolak', 0.0];
        }

        if ($registration->status === Registration::STATUS_PENDING) {
            return ['Menunggu Verifikasi Admin', 15.0];
        }

        if ($registration->status === Registration::STATUS_COMPLETED || $isEvaluationComplete) {
            return ['Selesai & Dinilai', 100.0];
        }

        // Approved & ongoing: 20% placement + 60% logbook progress + 20% evaluation completion
        $evalCount = $registration->evaluations->count();
        $evalPortion = min(20.0, $evalCount * 10.0);
        $logbookPortion = ($approvedLogbookPercentage / 100.0) * 60.0;
        $overall = round(min(99.0, 20.0 + $logbookPortion + $evalPortion), 1);

        $stage = $approvedLogbookPercentage >= 100.0
            ? 'Menunggu Penilaian Lengkap'
            : 'PKL Berjalan';

        return [$stage, $overall];
    }
}

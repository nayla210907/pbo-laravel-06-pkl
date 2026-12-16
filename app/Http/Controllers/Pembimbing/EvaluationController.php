<?php

namespace App\Http\Controllers\Pembimbing;

use App\Domain\PKL\Exceptions\PklDomainException;
use App\Domain\PKL\Services\EvaluationService;
use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pembimbing\SubmitEvaluationRequest;
use App\Models\Evaluation;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(
        private readonly EvaluationService $evaluationService,
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function index(Request $request): View
    {
        $mentor = $request->user()->mentor;
        $search = trim((string) $request->input('q', ''));

        $registrations = Registration::query()
            ->with(['student.user', 'company', 'academicEvaluation', 'companyEvaluation'])
            ->forMentor($mentor)
            ->whereIn('status', [Registration::STATUS_APPROVED, Registration::STATUS_COMPLETED])
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('registration_code', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($s) => $s->where('nim', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pembimbing.evaluations.index', compact('registrations', 'mentor', 'search'));
    }

    public function edit(Request $request, Registration $registration): View
    {
        $this->authorize('submitForRegistration', [Evaluation::class, $registration]);

        $mentor = $request->user()->mentor;
        $registration->load(['student.user', 'company', 'evaluations.histories.changer', 'academicEvaluation', 'companyEvaluation']);

        $currentEvaluation = $registration->evaluations
            ->firstWhere('evaluator_type', $mentor->type);

        $monitoring = $this->progressMonitor->monitor($registration);

        return view('pembimbing.evaluations.edit', compact('registration', 'mentor', 'currentEvaluation', 'monitoring'));
    }

    public function upsert(SubmitEvaluationRequest $request, Registration $registration): RedirectResponse
    {
        $this->authorize('submitForRegistration', [Evaluation::class, $registration]);

        $mentor = $request->user()->mentor;
        $data = $request->validated();

        try {
            $this->evaluationService->submitOrUpdate(
                registration: $registration,
                mentorModel: $mentor,
                scores: [
                    'discipline_score' => (float) $data['discipline_score'],
                    'technical_score' => (float) $data['technical_score'],
                    'communication_score' => (float) $data['communication_score'],
                    'report_score' => (float) ($data['report_score'] ?? 0),
                    'notes' => $data['notes'] ?? null,
                ],
                actor: $request->user(),
            );
        } catch (PklDomainException $e) {
            return back()->withErrors(['evaluation' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('pembimbing.evaluations.edit', $registration)
            ->with('status', 'Penilaian berhasil disimpan dan tercatat pada riwayat penilaian.');
    }
}

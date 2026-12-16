<?php

namespace App\Http\Controllers\Admin;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Evaluation;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Evaluation::class);

        $search = trim((string) $request->input('q', ''));
        $companyId = (string) $request->input('company_id', '');
        $status = (string) $request->input('status', '');

        $registrations = Registration::query()
            ->with(['student.user', 'company', 'academicEvaluation', 'companyEvaluation'])
            ->whereIn('status', [Registration::STATUS_APPROVED, Registration::STATUS_COMPLETED])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('registration_code', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($s) => $s->where('nim', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->when($companyId !== '', fn ($q) => $q->where('company_id', (int) $companyId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $companies = Company::query()->orderBy('name')->get();

        return view('admin.evaluations.index', compact('registrations', 'companies', 'search', 'companyId', 'status'));
    }

    public function show(Registration $registration): View
    {
        $this->authorize('view', $registration);
        $registration->load([
            'student.user',
            'company',
            'academicMentor.user',
            'companyMentor.user',
            'evaluations.histories.changer',
            'evaluations.mentor.user',
        ]);

        $monitoring = $this->progressMonitor->monitor($registration);

        return view('admin.evaluations.show', compact('registration', 'monitoring'));
    }
}

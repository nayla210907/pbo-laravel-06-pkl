<?php

namespace App\Http\Controllers\Pembimbing;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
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

        $registrations = Registration::query()
            ->with(['student.user', 'company', 'logbooks', 'evaluations'])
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
            ->paginate(10)
            ->withQueryString();

        $monitoringMap = $registrations->getCollection()->mapWithKeys(
            fn (Registration $reg) => [$reg->id => $this->progressMonitor->monitor($reg)]
        );

        return view('pembimbing.students.index', compact('registrations', 'monitoringMap', 'search', 'status', 'mentor'));
    }

    public function show(Registration $registration): View
    {
        $this->authorize('view', $registration);
        $registration->load(['student.user', 'company', 'academicMentor.user', 'companyMentor.user', 'logbooks', 'evaluations.histories']);
        $monitoring = $this->progressMonitor->monitor($registration);

        return view('pembimbing.students.show', compact('registration', 'monitoring'));
    }
}

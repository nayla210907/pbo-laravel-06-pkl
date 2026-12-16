<?php

namespace App\Http\Controllers\Admin;

use App\Domain\PKL\Exceptions\PklDomainException;
use App\Domain\PKL\Services\PklProgressMonitor;
use App\Domain\PKL\Services\RegistrationService;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Mentor;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(
        private readonly RegistrationService $registrationService,
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Registration::class);

        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');
        $companyId = (string) $request->input('company_id', '');

        $registrations = Registration::query()
            ->with(['student.user', 'company', 'academicMentor.user', 'companyMentor.user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('registration_code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($s) => $s->where('nim', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($companyId !== '', fn ($q) => $q->where('company_id', (int) $companyId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $companies = Company::query()->orderBy('name')->get();

        return view('admin.registrations.index', compact('registrations', 'companies', 'search', 'status', 'companyId'));
    }

    public function show(Registration $registration): View
    {
        $this->authorize('view', $registration);
        $registration->load(['student.user', 'company', 'academicMentor.user', 'companyMentor.user', 'verifier']);

        $academicMentors = Mentor::query()
            ->with('user')
            ->where('type', Mentor::TYPE_ACADEMIC)
            ->get();

        $companyMentors = Mentor::query()
            ->with('user')
            ->where('type', Mentor::TYPE_COMPANY)
            ->where('company_id', $registration->company_id)
            ->get();

        $monitoring = $this->progressMonitor->monitor($registration);

        return view('admin.registrations.show', compact('registration', 'academicMentors', 'companyMentors', 'monitoring'));
    }

    public function approve(Request $request, Registration $registration): RedirectResponse
    {
        $this->authorize('verify', $registration);

        $validated = $request->validate([
            'academic_mentor_id' => ['required', 'exists:mentors,id'],
            'company_mentor_id' => ['nullable', 'exists:mentors,id'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->registrationService->approve(
                registration: $registration,
                admin: $request->user(),
                academicMentorId: (int) $validated['academic_mentor_id'],
                companyMentorId: isset($validated['company_mentor_id']) && $validated['company_mentor_id'] !== ''
                    ? (int) $validated['company_mentor_id']
                    : null,
                adminNotes: $validated['admin_notes'] ?? null,
            );
        } catch (PklDomainException $e) {
            return back()->withErrors(['registration' => $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.registrations.show', $registration)->with('status', 'Pendaftaran PKL berhasil disetujui dan pembimbing telah ditetapkan.');
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $this->authorize('verify', $registration);

        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:1000'],
        ], [
            'admin_notes.required' => 'Alasan penolakan wajib diisi agar mahasiswa mengetahui catatan perbaikan.',
        ]);

        $registration->update([
            'status' => Registration::STATUS_REJECTED,
            'admin_notes' => $validated['admin_notes'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.registrations.show', $registration)->with('status', 'Pendaftaran PKL telah ditolak beserta catatan admin.');
    }

    public function complete(Request $request, Registration $registration): RedirectResponse
    {
        $this->authorize('verify', $registration);

        if ($registration->status !== Registration::STATUS_APPROVED) {
            return back()->withErrors(['registration' => 'Hanya PKL berstatus aktif yang dapat ditandai selesai.']);
        }

        $registration->update([
            'status' => Registration::STATUS_COMPLETED,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.registrations.show', $registration)->with('status', 'Status PKL mahasiswa diperbarui menjadi selesai.');
    }
}

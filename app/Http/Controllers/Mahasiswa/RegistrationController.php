<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Domain\PKL\Exceptions\PklDomainException;
use App\Domain\PKL\Services\RegistrationService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreRegistrationRequest;
use App\Models\Company;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(
        private readonly RegistrationService $registrationService
    ) {
    }

    public function index(Request $request): View
    {
        $student = $request->user()->student;
        $registrations = $student
            ? $student->registrations()
                ->with(['company', 'academicMentor.user', 'companyMentor.user'])
                ->latest()
                ->get()
            : collect();

        $canCreate = $student?->canCreateRegistration() ?? false;

        return view('mahasiswa.registrations.index', compact('student', 'registrations', 'canCreate'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $this->authorize('create', Registration::class);

        $student = $request->user()->student;
        if (! $student->canCreateRegistration()) {
            return redirect()
                ->route('mahasiswa.registrations.index')
                ->withErrors(['registration' => 'Anda masih memiliki pendaftaran PKL berstatus menunggu atau aktif.']);
        }

        $companies = Company::query()
            ->active()
            ->withActiveRegistrationsCount()
            ->orderBy('name')
            ->get()
            ->filter(fn (Company $company) => $company->hasAvailableQuota());

        return view('mahasiswa.registrations.create', compact('companies'));
    }

    public function store(StoreRegistrationRequest $request): RedirectResponse
    {
        $this->authorize('create', Registration::class);

        $student = $request->user()->student;
        $company = Company::findOrFail((int) $request->validated('company_id'));
        $documentPath = Storage::disk('local')->putFile('documents/registrations', $request->file('document'));

        try {
            $this->registrationService->submit($student, $company, [
                'title' => $request->validated('title'),
                'proposal_summary' => $request->validated('proposal_summary'),
                'start_date' => $request->validated('start_date'),
                'end_date' => $request->validated('end_date'),
                'target_logbook_count' => $request->validated('target_logbook_count') ?? 20,
                'document_path' => $documentPath,
            ]);
        } catch (PklDomainException $e) {
            Storage::disk('local')->delete($documentPath);

            return back()->withErrors(['registration' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('mahasiswa.registrations.index')
            ->with('status', 'Pendaftaran PKL berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    public function show(Registration $registration): View
    {
        $this->authorize('view', $registration);
        $registration->load(['company', 'academicMentor.user', 'companyMentor.user', 'verifier']);

        return view('mahasiswa.registrations.show', compact('registration'));
    }
}

<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\LogbookRequest;
use App\Models\Logbook;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        $activeRegistration = $student?->activeRegistration;
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        $logbooks = Logbook::query()
            ->with(['registration.company', 'reviewer'])
            ->whereHas('registration', fn ($q) => $q->where('student_id', $student?->id ?? 0))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(fn ($sub) => $sub->where('activity_title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%"));
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.logbooks.index', compact('logbooks', 'activeRegistration', 'search', 'status'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $registration = $request->user()->student?->activeRegistration;
        if (! $registration) {
            return redirect()
                ->route('mahasiswa.logbooks.index')
                ->withErrors(['logbook' => 'Logbook hanya dapat diisi apabila pendaftaran PKL Anda berstatus aktif/disetujui.']);
        }

        $this->authorize('create', [Logbook::class, $registration]);

        return view('mahasiswa.logbooks.create', compact('registration'));
    }

    public function store(LogbookRequest $request): RedirectResponse
    {
        $registration = $request->user()->student?->activeRegistration;
        if (! $registration) {
            abort(403, 'Pendaftaran PKL aktif tidak ditemukan.');
        }

        $this->authorize('create', [Logbook::class, $registration]);

        $evidencePath = $request->hasFile('evidence')
            ? Storage::disk('local')->putFile('documents/logbooks', $request->file('evidence'))
            : null;

        $registration->logbooks()->create([
            'activity_date' => $request->validated('activity_date'),
            'activity_title' => $request->validated('activity_title'),
            'description' => $request->validated('description'),
            'hours' => $request->validated('hours'),
            'evidence_path' => $evidencePath,
            'status' => Logbook::STATUS_PENDING,
        ]);

        return redirect()->route('mahasiswa.logbooks.index')->with('status', 'Catatan logbook harian berhasil disimpan.');
    }

    public function edit(Logbook $logbook): View
    {
        $this->authorize('update', $logbook);

        return view('mahasiswa.logbooks.edit', compact('logbook'));
    }

    public function update(LogbookRequest $request, Logbook $logbook): RedirectResponse
    {
        $this->authorize('update', $logbook);

        $evidencePath = $logbook->evidence_path;
        if ($request->hasFile('evidence')) {
            if ($evidencePath) {
                Storage::disk('local')->delete($evidencePath);
            }
            $evidencePath = Storage::disk('local')->putFile('documents/logbooks', $request->file('evidence'));
        }

        $logbook->update([
            'activity_date' => $request->validated('activity_date'),
            'activity_title' => $request->validated('activity_title'),
            'description' => $request->validated('description'),
            'hours' => $request->validated('hours'),
            'evidence_path' => $evidencePath,
            'status' => Logbook::STATUS_PENDING,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        return redirect()->route('mahasiswa.logbooks.index')->with('status', 'Logbook berhasil diperbarui dan dikirim ulang untuk persetujuan.');
    }

    public function destroy(Logbook $logbook): RedirectResponse
    {
        $this->authorize('delete', $logbook);
        $logbook->delete();

        return redirect()->route('mahasiswa.logbooks.index')->with('status', 'Catatan logbook berhasil diarsipkan.');
    }
}

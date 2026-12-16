<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembimbing\ReviewLogbookRequest;
use App\Models\Logbook;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $mentor = $request->user()->mentor;
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');
        $registrationId = (string) $request->input('registration_id', '');

        $logbooks = Logbook::query()
            ->with(['registration.student.user', 'registration.company', 'reviewer'])
            ->forMentor($mentor)
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('activity_title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('registration.student.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($registrationId !== '', fn ($q) => $q->where('registration_id', (int) $registrationId))
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $assignedRegistrations = Registration::query()
            ->with('student.user')
            ->forMentor($mentor)
            ->get();

        return view('pembimbing.logbooks.index', compact('logbooks', 'assignedRegistrations', 'search', 'status', 'registrationId'));
    }

    public function review(ReviewLogbookRequest $request, Logbook $logbook): RedirectResponse
    {
        $this->authorize('review', $logbook);
        $data = $request->validated();

        $logbook->update([
            'status' => $data['status'],
            'mentor_notes' => $data['mentor_notes'] ?? ($data['status'] === Logbook::STATUS_APPROVED ? 'Kegiatan logbook disetujui.' : null),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $message = $data['status'] === Logbook::STATUS_APPROVED
            ? 'Logbook mahasiswa berhasil disetujui.'
            : 'Logbook dikembalikan untuk revisi mahasiswa.';

        return back()->with('status', $message);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Registration;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function registrationDocument(Registration $registration): StreamedResponse
    {
        $this->authorize('view', $registration);

        if (! $registration->document_path || ! Storage::disk('local')->exists($registration->document_path)) {
            abort(404, 'Dokumen pendukung tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('local')->download($registration->document_path);
    }

    public function logbookEvidence(Logbook $logbook): StreamedResponse
    {
        $this->authorize('view', $logbook);

        if (! $logbook->evidence_path || ! Storage::disk('local')->exists($logbook->evidence_path)) {
            abort(404, 'Bukti kegiatan logbook tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('local')->download($logbook->evidence_path);
    }
}

<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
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
        $student = $request->user()->student;
        $registration = $student?->activeOrPendingRegistration() ?? $student?->latestRegistration;

        if ($registration) {
            $registration->load([
                'company',
                'academicMentor.user',
                'companyMentor.user',
                'evaluations.histories.changer',
                'evaluations.mentor.user',
            ]);
        }

        $monitoring = $registration ? $this->progressMonitor->monitor($registration) : null;

        return view('mahasiswa.evaluations.index', compact('registration', 'monitoring'));
    }
}

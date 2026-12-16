<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Domain\PKL\Participants\ParticipantFactory;
use App\Domain\PKL\Services\PklProgressMonitor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly PklProgressMonitor $progressMonitor
    ) {
    }

    public function __invoke(Request $request): View
    {
        $user = $request->user()->loadMissing(
            'student.registrations.company',
            'student.registrations.academicMentor.user',
            'student.registrations.companyMentor.user',
            'student.registrations.logbooks',
            'student.registrations.evaluations'
        );

        $student = $user->student;
        $participant = $student ? ParticipantFactory::fromUser($user)->getProfileSummary() : null;

        $registration = $student?->activeOrPendingRegistration() ?? $student?->latestRegistration;
        $monitoring = $registration ? $this->progressMonitor->monitor($registration) : null;
        $recentLogbooks = $registration
            ? $registration->logbooks()->orderByDesc('activity_date')->orderByDesc('id')->take(5)->get()
            : collect();

        return view('mahasiswa.dashboard', compact('student', 'participant', 'registration', 'monitoring', 'recentLogbooks'));
    }
}

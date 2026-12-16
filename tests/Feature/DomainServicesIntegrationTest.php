<?php

namespace Tests\Feature;

use App\Domain\PKL\Evaluations\EvaluationDispatcher;
use App\Domain\PKL\Exceptions\DuplicateRegistrationException;
use App\Domain\PKL\Exceptions\UnauthorizedMentorException;
use App\Domain\PKL\Participants\InternStudent;
use App\Domain\PKL\Participants\Mentor as DomainMentor;
use App\Domain\PKL\Participants\ParticipantFactory;
use App\Domain\PKL\Services\EvaluationService;
use App\Domain\PKL\Services\PklProgressMonitor;
use App\Domain\PKL\Services\RegistrationService;
use App\Models\Company;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainServicesIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_factory_maps_users_polymorphically(): void
    {
        $this->seed();

        $studentUser = User::where('email', 'mahasiswa1@pkl.ac.id')->firstOrFail();
        $mentorUser = User::where('email', 'dosen1@pkl.ac.id')->firstOrFail();

        $studentParticipant = ParticipantFactory::fromUser($studentUser);
        $mentorParticipant = ParticipantFactory::fromUser($mentorUser);

        $this->assertInstanceOf(InternStudent::class, $studentParticipant);
        $this->assertInstanceOf(DomainMentor::class, $mentorParticipant);
        $this->assertSame('Mahasiswa PKL', $studentParticipant->getRoleLabel());
        $this->assertSame('Pembimbing Kampus', $mentorParticipant->getRoleLabel());
    }

    public function test_pkl_progress_monitor_calculates_percentages_warnings_and_grades(): void
    {
        $this->seed();

        $monitor = new PklProgressMonitor;

        // Andi: 3 approved, 1 revision, 1 pending out of target 20, plus complete evaluations
        $regAndi = Registration::where('registration_code', 'PKL-2026-0001')->firstOrFail();
        $reportAndi = $monitor->monitor($regAndi);

        $this->assertSame(3, $reportAndi['approved_count']);
        $this->assertSame(1, $reportAndi['pending_count']);
        $this->assertSame(1, $reportAndi['revision_count']);
        $this->assertSame(2, $reportAndi['unapproved_count']);
        $this->assertSame(15.0, $reportAndi['approved_percentage']);
        $this->assertFalse($reportAndi['has_logbook_warning']);
        $this->assertTrue($reportAndi['evaluation_summary']['is_complete']);
        $this->assertSame('A', $reportAndi['evaluation_summary']['grade']);

        // Dewi: last logbook 7 days ago -> warning active
        $regDewi = Registration::where('registration_code', 'PKL-2026-0002')->firstOrFail();
        $reportDewi = $monitor->monitor($regDewi);

        $this->assertTrue($reportDewi['has_logbook_warning']);
        $this->assertGreaterThanOrEqual(7, $reportDewi['days_since_last_logbook']);
        $this->assertNotNull($reportDewi['warning_message']);
        $this->assertFalse($reportDewi['evaluation_summary']['is_complete']);
    }

    public function test_evaluation_service_enforces_assignment_and_records_history(): void
    {
        $this->seed();

        $service = new EvaluationService;
        $regDewi = Registration::where('registration_code', 'PKL-2026-0002')->firstOrFail();
        $assignedAcademic = Mentor::where('nip_or_code', '198811202015042003')->firstOrFail();
        $unassignedAcademic = Mentor::where('nip_or_code', '198204152010011008')->firstOrFail();

        // Assigned mentor succeeds
        $eval = $service->submitOrUpdate($regDewi, $assignedAcademic, [
            'discipline_score' => 88,
            'technical_score' => 86,
            'communication_score' => 84,
            'report_score' => 90,
            'notes' => 'Penilaian awal via EvaluationService',
        ], $assignedAcademic->user);

        $this->assertSame(87.2, $eval->final_component_score);
        $this->assertCount(1, $eval->histories);

        // Unassigned mentor is rejected via UnauthorizedMentorException
        $this->expectException(UnauthorizedMentorException::class);
        $service->submitOrUpdate($regDewi, $unassignedAcademic, [
            'discipline_score' => 80,
            'technical_score' => 80,
            'communication_score' => 80,
            'report_score' => 80,
        ], $unassignedAcademic->user);
    }

    public function test_registration_service_and_dispatcher_model_overload(): void
    {
        $this->seed();

        $regService = new RegistrationService;
        $student4 = Student::where('nim', '230101004')->firstOrFail();
        $company = Company::where('name', 'PT Sinergi Data Nusantara')->firstOrFail();

        $created = $regService->submit($student4, $company, [
            'title' => 'Dashboard Analitik Penjualan',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(65)->toDateString(),
            'document_path' => 'documents/registrations/nabila.pdf',
        ]);

        $this->assertSame(Registration::STATUS_PENDING, $created->status);

        // Overloaded dispatcher accepts Eloquent Evaluation model directly
        $regAndi = Registration::where('registration_code', 'PKL-2026-0001')->firstOrFail();
        $dispatcher = new EvaluationDispatcher;
        $domainEval = $dispatcher->build($regAndi->academicEvaluation);
        $this->assertSame('academic', $domainEval->getEvaluatorType());

        // Second registration attempt for student4 must throw DuplicateRegistrationException
        $this->expectException(DuplicateRegistrationException::class);
        $regService->submit($student4->fresh(), $company, [
            'title' => 'Duplikat',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(65)->toDateString(),
            'document_path' => 'documents/registrations/nabila2.pdf',
        ]);
    }
}

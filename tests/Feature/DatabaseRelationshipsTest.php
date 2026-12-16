<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Evaluation;
use App\Models\EvaluationHistory;
use App\Models\Logbook;
use App\Models\Mentor;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class DatabaseRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_relationships_and_quota_counting_work_properly(): void
    {
        $this->seed();

        $student = Student::where('nim', '230101001')->firstOrFail();
        $this->assertEquals('Andi Pratama', $student->user->name);
        $this->assertNotNull($student->activeRegistration);

        $companyNusantara = Company::where('name', 'PT Nusantara Digital Solusi')->firstOrFail();
        // Andi is approved (1), Rizky is pending (should NOT consume quota)
        $this->assertEquals(1, $companyNusantara->usedQuota());
        $this->assertEquals(3, $companyNusantara->remainingQuota());
        $this->assertTrue($companyNusantara->hasAvailableQuota());

        $registration = $student->activeRegistration;
        $this->assertEquals('Dr. Hendra Wijaya, M.Kom', $registration->academicMentor->user->name);
        $this->assertEquals('Budi Santoso, S.Kom', $registration->companyMentor->user->name);
        $this->assertCount(5, $registration->logbooks);
        $this->assertNotNull($registration->academicEvaluation);
        $this->assertNotNull($registration->companyEvaluation);

        // Combined 50/50 score check
        $combined = $registration->calculateCombinedScore();
        $this->assertNotNull($combined);
        $this->assertEquals('A', Registration::determineGrade($combined));
    }

    public function test_student_cannot_have_multiple_pending_or_approved_registrations(): void
    {
        $this->seed();

        $student = Student::where('nim', '230101001')->firstOrFail();
        $company = Company::where('name', 'CV Karya Inovasi Mandiri')->firstOrFail();

        $this->expectException(DomainException::class);

        Registration::create([
            'registration_code' => 'PKL-2026-9999',
            'student_id' => $student->id,
            'company_id' => $company->id,
            'title' => 'Duplicate Pending Registration',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'document_path' => 'documents/test.pdf',
            'status' => Registration::STATUS_PENDING,
        ]);
    }

    public function test_mentor_only_sees_assigned_students_and_cannot_evaluate_unassigned(): void
    {
        $this->seed();

        $academicMentor1 = Mentor::where('nip_or_code', '198204152010011008')->firstOrFail();
        $academicMentor2 = Mentor::where('nip_or_code', '198811202015042003')->firstOrFail();

        $studentsForMentor1 = Student::assignedToMentor($academicMentor1)->pluck('nim')->all();
        $this->assertEquals(['230101001'], $studentsForMentor1);

        $dewiReg = Registration::where('registration_code', 'PKL-2026-0002')->firstOrFail();
        $this->assertFalse($academicMentor1->isAssignedToRegistration($dewiReg));
        $this->assertTrue($academicMentor2->isAssignedToRegistration($dewiReg));

        $this->expectException(DomainException::class);

        Evaluation::create([
            'registration_id' => $dewiReg->id,
            'mentor_id' => $academicMentor1->id,
            'evaluator_user_id' => $academicMentor1->user_id,
            'evaluator_type' => Evaluation::TYPE_ACADEMIC,
            'discipline_score' => 85,
            'technical_score' => 85,
            'communication_score' => 85,
            'report_score' => 85,
            'evaluated_at' => now(),
        ]);
    }

    public function test_evaluation_scores_must_be_within_zero_to_hundred(): void
    {
        $this->seed();

        $dewiReg = Registration::where('registration_code', 'PKL-2026-0002')->firstOrFail();
        $mentor2 = Mentor::where('nip_or_code', '198811202015042003')->firstOrFail();

        $this->expectException(InvalidArgumentException::class);

        Evaluation::create([
            'registration_id' => $dewiReg->id,
            'mentor_id' => $mentor2->id,
            'evaluator_user_id' => $mentor2->user_id,
            'evaluator_type' => Evaluation::TYPE_ACADEMIC,
            'discipline_score' => 105,
            'technical_score' => 85,
            'communication_score' => 85,
            'report_score' => 85,
            'evaluated_at' => now(),
        ]);
    }

    public function test_evaluation_history_records_changes_before_update_and_soft_deletes_preserve_data(): void
    {
        $this->seed();

        $reg = Registration::where('registration_code', 'PKL-2026-0001')->firstOrFail();
        $academicEval = $reg->academicEvaluation;

        $this->assertCount(2, $academicEval->histories);
        $latestHistory = $academicEval->histories()->first();
        $this->assertEquals(EvaluationHistory::ACTION_UPDATED, $latestHistory->action);
        $this->assertEquals(82.0, $latestHistory->previous_scores['report_score']);
        $this->assertEquals(88.0, $latestHistory->report_score);

        // Soft delete check preserves student & registration records
        $student = Student::where('nim', '230101004')->firstOrFail();
        $student->delete();
        $this->assertSoftDeleted('students', ['id' => $student->id]);
        $this->assertNotNull(Student::withTrashed()->find($student->id));
    }
}

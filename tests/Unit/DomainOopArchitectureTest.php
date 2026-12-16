<?php

namespace Tests\Unit;

use App\Domain\PKL\Contracts\EvaluationInterface;
use App\Domain\PKL\Evaluations\AcademicEvaluation;
use App\Domain\PKL\Evaluations\BaseEvaluation;
use App\Domain\PKL\Evaluations\CompanyEvaluation;
use App\Domain\PKL\Evaluations\EvaluationDispatcher;
use App\Domain\PKL\Evaluations\GradePolicy;
use App\Domain\PKL\Exceptions\DuplicateRegistrationException;
use App\Domain\PKL\Exceptions\InvalidScoreException;
use App\Domain\PKL\Exceptions\UnauthorizedMentorException;
use App\Domain\PKL\Participants\InternStudent;
use App\Domain\PKL\Participants\Mentor;
use App\Domain\PKL\Participants\Participant;
use App\Models\Evaluation;
use BadMethodCallException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

class DomainOopArchitectureTest extends TestCase
{
    public function test_abstraction_inheritance_and_polymorphism_for_participants(): void
    {
        $student = new InternStudent(
            id: 1,
            name: '  Andi Pratama ',
            email: 'ANDI@PKL.AC.ID',
            nim: '230101001',
            studyProgram: 'Teknik Informatika',
            batchYear: 2023,
            activeRegistrationStatus: null,
            active: true,
        );

        $mentor = new Mentor(
            id: 2,
            name: 'Dr. Hendra Wijaya',
            email: 'hendra@pkl.ac.id',
            nipOrCode: '198204152010011008',
            mentorType: 'academic',
            assignedRegistrationIds: [10, 12],
            active: true,
        );

        /** @var list<Participant> $participants */
        $participants = [$student, $mentor];

        $this->assertTrue((new ReflectionClass(Participant::class))->isAbstract());
        $this->assertInstanceOf(Participant::class, $student);
        $this->assertInstanceOf(Participant::class, $mentor);

        // Polymorphic dispatch via getProfileSummary() + overridden getRoleLabel()
        $summaries = array_map(fn (Participant $p) => $p->getProfileSummary(), $participants);
        $this->assertSame('Mahasiswa PKL', $summaries[0]['role_label']);
        $this->assertSame('Pembimbing Kampus', $summaries[1]['role_label']);
        $this->assertSame('andi@pkl.ac.id', $student->getEmail());
        $this->assertTrue($student->canApplyForPkl());
    }

    public function test_encapsulation_and_constructor_validation_throw_exceptions(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new InternStudent(
            id: 1,
            name: 'Andi',
            email: 'bukan-email-valid',
            nim: '230101001',
            studyProgram: 'TI',
            batchYear: 2023,
        );
    }

    public function test_evaluation_interface_overriding_and_final_grade_policy(): void
    {
        $academic = new AcademicEvaluation(80, 90, 80, 90, 'Sangat baik');
        $company = new CompanyEvaluation(90, 80, 90, 'Disiplin tinggi');

        $this->assertInstanceOf(EvaluationInterface::class, $academic);
        $this->assertInstanceOf(EvaluationInterface::class, $company);

        // Academic: 80*0.20 + 90*0.30 + 80*0.20 + 90*0.30 = 16 + 27 + 16 + 27 = 86.0
        $this->assertSame(86.0, $academic->calculateComponentScore());
        // Company: 90*0.30 + 80*0.45 + 90*0.25 = 27 + 36 + 22.5 = 85.5
        $this->assertSame(85.5, $company->calculateComponentScore());

        // Final method getWeightedContribution(): 86*0.5 = 43.0, 85.5*0.5 = 42.75
        $this->assertSame(43.0, $academic->getWeightedContribution());
        $this->assertSame(42.75, $company->getWeightedContribution());

        $summary = GradePolicy::summarize([$academic, $company]);
        $this->assertTrue($summary['is_complete']);
        $this->assertSame(85.75, $summary['final_score']);
        $this->assertSame('A', $summary['grade']);
        $this->assertSame('Sangat Memuaskan', $summary['predicate']);
    }

    public function test_final_class_and_final_method_modifiers_are_enforced(): void
    {
        $gradePolicyReflection = new ReflectionClass(GradePolicy::class);
        $this->assertTrue($gradePolicyReflection->isFinal());

        $weightedMethod = new ReflectionMethod(BaseEvaluation::class, 'getWeightedContribution');
        $this->assertTrue($weightedMethod->isFinal());
    }

    public function test_method_overloading_alternative_via_evaluation_dispatcher(): void
    {
        $dispatcher = new EvaluationDispatcher;

        // Variant 1: positional scalar parameters
        $academic = $dispatcher->build(Evaluation::TYPE_ACADEMIC, 80, 85, 90, 85, 'Catatan posisi');
        $this->assertInstanceOf(AcademicEvaluation::class, $academic);
        $this->assertSame(85.0, $academic->calculateComponentScore());

        // Variant 2: associative array payload
        $company = $dispatcher->build(Evaluation::TYPE_COMPANY, [
            'discipline_score' => 90,
            'technical_score' => 80,
            'communication_score' => 90,
        ], 'Catatan array');
        $this->assertInstanceOf(CompanyEvaluation::class, $company);
        $this->assertSame(85.5, $company->calculateComponentScore());
    }

    public function test_dispatcher_throws_bad_method_call_for_unknown_method(): void
    {
        $dispatcher = new EvaluationDispatcher;
        $this->expectException(BadMethodCallException::class);
        $dispatcher->unknownMethod();
    }

    public function test_custom_domain_exceptions(): void
    {
        try {
            new AcademicEvaluation(120, 80, 80, 80);
            $this->fail('Expected InvalidScoreException');
        } catch (InvalidScoreException $e) {
            $this->assertStringContainsString('0 sampai 100', $e->getMessage());
        }

        $mentor = new Mentor(1, 'Budi', 'budi@pkl.ac.id', 'CMP-1', 'company', 'PT Test', [5]);
        try {
            $mentor->ensureCanAccessRegistration(99);
            $this->fail('Expected UnauthorizedMentorException');
        } catch (UnauthorizedMentorException $e) {
            $this->assertStringContainsString('#99', $e->getMessage());
        }

        $student = new InternStudent(1, 'Rizky', 'rizky@pkl.ac.id', '230101003', 'TI', 2023, 'pending');
        $this->expectException(DuplicateRegistrationException::class);
        $student->ensureCanApplyForPkl();
    }
}

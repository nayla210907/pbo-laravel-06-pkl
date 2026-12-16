<?php

namespace App\Domain\PKL\Participants;

use App\Domain\PKL\Exceptions\DuplicateRegistrationException;
use App\Models\Registration;
use App\Models\Student;

/**
 * Domain representation of a student participating in PKL.
 */
class InternStudent extends Participant
{
    public function __construct(
        int $id,
        string $name,
        string $email,
        private readonly string $nim,
        private readonly string $studyProgram,
        private readonly int $batchYear,
        private readonly ?string $activeRegistrationStatus = null,
        bool $active = true
    ) {
        parent::__construct($id, $name, $email, $active);
    }

    public static function fromModel(Student $student): self
    {
        $student->loadMissing(['user', 'registrations']);
        $pendingOrActive = $student->activeOrPendingRegistration();

        return new self(
            id: $student->id,
            name: $student->user->name,
            email: $student->user->email,
            nim: $student->nim,
            studyProgram: $student->study_program,
            batchYear: (int) $student->batch_year,
            activeRegistrationStatus: $pendingOrActive?->status,
            active: (bool) $student->user->is_active,
        );
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getStudyProgram(): string
    {
        return $this->studyProgram;
    }

    public function getBatchYear(): int
    {
        return $this->batchYear;
    }

    public function canApplyForPkl(): bool
    {
        return $this->isActive()
            && ! in_array($this->activeRegistrationStatus, [
                Registration::STATUS_PENDING,
                Registration::STATUS_APPROVED,
            ], true);
    }

    public function ensureCanApplyForPkl(): void
    {
        if (! $this->canApplyForPkl()) {
            throw DuplicateRegistrationException::activeOrPendingExists($this->nim);
        }
    }

    public function getRoleLabel(): string
    {
        return 'Mahasiswa PKL';
    }

    /**
     * @return list<string>
     */
    public function getCapabilities(): array
    {
        return [
            'submit_registration',
            'submit_daily_logbook',
            'view_pkl_progress',
            'view_final_evaluation',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getProfileSummary(): array
    {
        return array_merge(parent::getProfileSummary(), [
            'nim' => $this->nim,
            'study_program' => $this->studyProgram,
            'batch_year' => $this->batchYear,
            'active_registration_status' => $this->activeRegistrationStatus,
            'can_apply' => $this->canApplyForPkl(),
        ]);
    }
}

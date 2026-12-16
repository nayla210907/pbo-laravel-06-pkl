<?php

namespace App\Domain\PKL\Participants;

use App\Domain\PKL\Exceptions\UnauthorizedMentorException;
use App\Models\Mentor as MentorModel;

/**
 * Domain representation of an academic or company PKL mentor.
 */
class Mentor extends Participant
{
    /**
     * @param  list<int>  $assignedRegistrationIds
     */
    public function __construct(
        int $id,
        string $name,
        string $email,
        private readonly string $nipOrCode,
        private readonly string $mentorType,
        private readonly ?string $companyName = null,
        private readonly array $assignedRegistrationIds = [],
        bool $active = true
    ) {
        parent::__construct($id, $name, $email, $active);
    }

    public static function fromModel(MentorModel $mentor): self
    {
        $mentor->loadMissing(['user', 'company']);

        $assignedIds = $mentor->assignedRegistrations()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return new self(
            id: $mentor->id,
            name: $mentor->user->name,
            email: $mentor->user->email,
            nipOrCode: $mentor->nip_or_code,
            mentorType: $mentor->type,
            companyName: $mentor->company?->name,
            assignedRegistrationIds: $assignedIds,
            active: (bool) $mentor->user->is_active,
        );
    }

    public function getNipOrCode(): string
    {
        return $this->nipOrCode;
    }

    public function getMentorType(): string
    {
        return $this->mentorType;
    }

    public function isAcademic(): bool
    {
        return $this->mentorType === MentorModel::TYPE_ACADEMIC;
    }

    public function isCompany(): bool
    {
        return $this->mentorType === MentorModel::TYPE_COMPANY;
    }

    public function canAccessRegistration(int $registrationId): bool
    {
        return $this->isActive() && in_array($registrationId, $this->assignedRegistrationIds, true);
    }

    public function ensureCanAccessRegistration(int $registrationId): void
    {
        if (! $this->canAccessRegistration($registrationId)) {
            throw UnauthorizedMentorException::notAssigned($this->getName(), $registrationId);
        }
    }

    public function getRoleLabel(): string
    {
        return $this->isCompany() ? 'Pembimbing Perusahaan' : 'Pembimbing Kampus';
    }

    /**
     * @return list<string>
     */
    public function getCapabilities(): array
    {
        return [
            'view_assigned_students',
            'review_student_logbooks',
            'submit_student_evaluation',
            'monitor_student_progress',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getProfileSummary(): array
    {
        return array_merge(parent::getProfileSummary(), [
            'nip_or_code' => $this->nipOrCode,
            'mentor_type' => $this->mentorType,
            'company_name' => $this->companyName,
            'assigned_student_count' => count($this->assignedRegistrationIds),
        ]);
    }
}

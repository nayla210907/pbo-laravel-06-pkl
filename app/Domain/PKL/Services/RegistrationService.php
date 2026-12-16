<?php

namespace App\Domain\PKL\Services;

use App\Domain\PKL\Exceptions\QuotaExceededException;
use App\Domain\PKL\Participants\InternStudent;
use App\Models\Company;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Coordinates PKL registration submission and admin verification using Domain OOP invariants.
 */
class RegistrationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(Student $student, Company $company, array $data): Registration
    {
        InternStudent::fromModel($student)->ensureCanApplyForPkl();

        if (! $company->hasAvailableQuota()) {
            throw QuotaExceededException::forCompany($company->name);
        }

        return DB::transaction(function () use ($student, $company, $data): Registration {
            return Registration::create([
                'registration_code' => $this->generateCode(),
                'student_id' => $student->id,
                'company_id' => $company->id,
                'title' => $data['title'],
                'proposal_summary' => $data['proposal_summary'] ?? null,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'target_logbook_count' => $data['target_logbook_count'] ?? 20,
                'document_path' => $data['document_path'],
                'status' => Registration::STATUS_PENDING,
            ]);
        });
    }

    public function approve(
        Registration $registration,
        User $admin,
        int $academicMentorId,
        ?int $companyMentorId = null,
        ?string $adminNotes = null
    ): Registration {
        $company = $registration->company;
        if (! $company || ! $company->hasAvailableQuota()) {
            throw QuotaExceededException::forCompany($company?->name ?? 'Terpilih');
        }

        return DB::transaction(function () use ($registration, $admin, $academicMentorId, $companyMentorId, $adminNotes): Registration {
            $registration->update([
                'status' => Registration::STATUS_APPROVED,
                'academic_mentor_id' => $academicMentorId,
                'company_mentor_id' => $companyMentorId,
                'admin_notes' => $adminNotes,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $registration->fresh();
        });
    }

    private function generateCode(): string
    {
        $year = now()->format('Y');
        $nextNumber = Registration::withTrashed()->count() + 1;

        return sprintf('PKL-%s-%04d', $year, $nextNumber);
    }
}

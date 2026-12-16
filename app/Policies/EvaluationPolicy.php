<?php

namespace App\Policies;

use App\Models\Evaluation;
use App\Models\Registration;
use App\Models\User;

class EvaluationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Evaluation $evaluation): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $registration = $evaluation->registration;
        if (! $registration) {
            return false;
        }

        if ($user->isMahasiswa()) {
            return (int) $user->student?->id === (int) $registration->student_id;
        }

        if ($user->isPembimbing() && $user->mentor) {
            return $user->mentor->isAssignedToRegistration($registration);
        }

        return false;
    }

    public function submitForRegistration(User $user, Registration $registration): bool
    {
        return $user->isPembimbing()
            && $user->mentor !== null
            && $user->mentor->isAssignedToRegistration($registration)
            && in_array($registration->status, [Registration::STATUS_APPROVED, Registration::STATUS_COMPLETED], true);
    }

    public function update(User $user, Evaluation $evaluation): bool
    {
        return $user->isPembimbing()
            && $user->mentor !== null
            && $evaluation->registration !== null
            && $user->mentor->type === $evaluation->evaluator_type
            && $user->mentor->isAssignedToRegistration($evaluation->registration);
    }
}

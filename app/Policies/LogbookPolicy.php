<?php

namespace App\Policies;

use App\Models\Logbook;
use App\Models\Registration;
use App\Models\User;

class LogbookPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Logbook $logbook): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $registration = $logbook->registration;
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

    public function create(User $user, Registration $registration): bool
    {
        return $user->isMahasiswa()
            && (int) $user->student?->id === (int) $registration->student_id
            && $registration->status === Registration::STATUS_APPROVED;
    }

    public function update(User $user, Logbook $logbook): bool
    {
        return $user->isMahasiswa()
            && (int) $user->student?->id === (int) $logbook->registration?->student_id
            && in_array($logbook->status, [Logbook::STATUS_PENDING, Logbook::STATUS_REVISION], true);
    }

    public function review(User $user, Logbook $logbook): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isPembimbing()
            && $user->mentor !== null
            && $logbook->registration !== null
            && $user->mentor->isAssignedToRegistration($logbook->registration);
    }

    public function delete(User $user, Logbook $logbook): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isMahasiswa()
            && (int) $user->student?->id === (int) $logbook->registration?->student_id
            && $logbook->status === Logbook::STATUS_PENDING;
    }
}

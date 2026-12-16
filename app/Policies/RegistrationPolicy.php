<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Registration $registration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return (int) $user->student?->id === (int) $registration->student_id;
        }

        if ($user->isPembimbing() && $user->mentor) {
            return $user->mentor->isAssignedToRegistration($registration);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isMahasiswa() && $user->student !== null;
    }

    public function verify(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }
}

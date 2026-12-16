<?php

namespace App\Policies;

use App\Models\Mentor;
use App\Models\User;

class MentorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Mentor $mentor): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPembimbing()) {
            return (int) $user->mentor?->id === (int) $mentor->id;
        }

        if ($user->isMahasiswa() && $user->student) {
            return $user->student->registrations()
                ->where(function ($q) use ($mentor): void {
                    $q->where('academic_mentor_id', $mentor->id)
                        ->orWhere('company_mentor_id', $mentor->id);
                })
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Mentor $mentor): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Mentor $mentor): bool
    {
        return $user->isAdmin();
    }
}

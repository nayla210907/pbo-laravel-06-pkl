<?php

namespace App\Domain\PKL\Participants;

use App\Domain\PKL\Exceptions\PklDomainException;
use App\Models\User;

/**
 * Final factory class producing concrete Participant instances polymorphically.
 */
final class ParticipantFactory
{
    public static function fromUser(User $user): Participant
    {
        if ($user->isMahasiswa()) {
            $student = $user->student;
            if (! $student) {
                throw new PklDomainException("Profil mahasiswa untuk {$user->email} belum tersedia.");
            }

            return InternStudent::fromModel($student);
        }

        if ($user->isPembimbing()) {
            $mentor = $user->mentor;
            if (! $mentor) {
                throw new PklDomainException("Profil pembimbing untuk {$user->email} belum tersedia.");
            }

            return Mentor::fromModel($mentor);
        }

        throw new PklDomainException("Role {$user->role} tidak dipetakan ke Participant PKL.");
    }
}

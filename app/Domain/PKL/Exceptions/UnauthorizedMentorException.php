<?php

namespace App\Domain\PKL\Exceptions;

/**
 * Thrown when a mentor attempts to access or evaluate an unassigned student/registration.
 */
class UnauthorizedMentorException extends PklDomainException
{
    public static function notAssigned(string $mentorName, int $registrationId): self
    {
        return new self("Pembimbing {$mentorName} tidak memiliki penugasan pada pendaftaran PKL #{$registrationId}.");
    }
}

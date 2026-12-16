<?php

namespace App\Domain\PKL\Exceptions;

/**
 * Thrown when a student tries to submit a new registration while another pending/approved registration exists.
 */
class DuplicateRegistrationException extends PklDomainException
{
    public static function activeOrPendingExists(string $nim): self
    {
        return new self("Mahasiswa dengan NIM {$nim} masih memiliki pendaftaran PKL berstatus menunggu atau aktif.");
    }
}

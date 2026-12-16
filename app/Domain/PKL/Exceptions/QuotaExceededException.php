<?php

namespace App\Domain\PKL\Exceptions;

/**
 * Thrown when a company has no remaining active PKL quota.
 */
class QuotaExceededException extends PklDomainException
{
    public static function forCompany(string $companyName): self
    {
        return new self("Kuota mahasiswa PKL aktif untuk perusahaan {$companyName} sudah penuh.");
    }
}

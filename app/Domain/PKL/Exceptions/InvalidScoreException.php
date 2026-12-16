<?php

namespace App\Domain\PKL\Exceptions;

/**
 * Thrown when an evaluation score falls outside the valid 0..100 range.
 */
class InvalidScoreException extends PklDomainException
{
    public static function outOfRange(string $fieldLabel, float $score): self
    {
        return new self("{$fieldLabel} ({$score}) harus berada dalam rentang 0 sampai 100.");
    }
}

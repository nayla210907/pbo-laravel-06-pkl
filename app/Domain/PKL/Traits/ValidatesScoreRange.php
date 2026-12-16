<?php

namespace App\Domain\PKL\Traits;

use App\Domain\PKL\Exceptions\InvalidScoreException;

/**
 * Reusable score validation and rounding utilities for evaluation and monitoring classes.
 */
trait ValidatesScoreRange
{
    protected function validateScore(float $score, string $fieldLabel): float
    {
        if ($score < 0.0 || $score > 100.0) {
            throw InvalidScoreException::outOfRange($fieldLabel, $score);
        }

        return round($score, 2);
    }

    protected function roundScore(float $score): float
    {
        return round($score, 2);
    }
}

<?php

namespace App\Domain\PKL\Traits;

use Carbon\CarbonInterface;

/**
 * Shared Indonesian date & status formatting helpers for domain summaries.
 */
trait HasFormattedTimestamps
{
    protected function formatReadableDate(?CarbonInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        return $date->translatedFormat('d M Y');
    }
}

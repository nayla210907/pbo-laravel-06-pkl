<?php

namespace App\Domain\PKL\Contracts;

use App\Models\Registration;

/**
 * Contract for services that monitor PKL progress for a given registration.
 */
interface MonitorableInterface
{
    /**
     * @return array<string, mixed>
     */
    public function monitor(Registration $registration): array;
}

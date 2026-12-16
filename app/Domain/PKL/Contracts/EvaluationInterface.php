<?php

namespace App\Domain\PKL\Contracts;

/**
 * Contract for PKL evaluation components (Academic & Company).
 */
interface EvaluationInterface
{
    public function calculateComponentScore(): float;

    public function getWeight(): float;

    public function getWeightedContribution(): float;

    public function getEvaluatorType(): string;

    /**
     * @return array<string, float|string|null>
     */
    public function getScoreBreakdown(): array;
}

<?php

namespace App\Domain\PKL\Evaluations;

use App\Models\Evaluation;

/**
 * Company (industry mentor) PKL evaluation with 50% final weight.
 */
class CompanyEvaluation extends BaseEvaluation
{
    public static function fromModel(Evaluation $evaluation): self
    {
        return new self(
            disciplineScore: (float) $evaluation->discipline_score,
            technicalScore: (float) $evaluation->technical_score,
            communicationScore: (float) $evaluation->communication_score,
            notes: $evaluation->notes,
        );
    }

    public function calculateComponentScore(): float
    {
        return $this->roundScore(
            ($this->disciplineScore * 0.30)
            + ($this->technicalScore * 0.45)
            + ($this->communicationScore * 0.25)
        );
    }

    public function getWeight(): float
    {
        return 0.50;
    }

    public function getEvaluatorType(): string
    {
        return Evaluation::TYPE_COMPANY;
    }

    /**
     * @return array<string, float|string|null>
     */
    public function getScoreBreakdown(): array
    {
        return [
            'evaluator_type' => $this->getEvaluatorType(),
            'discipline_score' => $this->disciplineScore,
            'technical_score' => $this->technicalScore,
            'communication_score' => $this->communicationScore,
            'report_score' => 0.0,
            'component_score' => $this->calculateComponentScore(),
            'weight' => $this->getWeight(),
            'weighted_contribution' => $this->getWeightedContribution(),
            'notes' => $this->notes,
        ];
    }
}

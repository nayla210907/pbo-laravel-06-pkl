<?php

namespace App\Domain\PKL\Evaluations;

use App\Models\Evaluation;

/**
 * Academic (campus mentor) PKL evaluation with 50% final weight.
 */
class AcademicEvaluation extends BaseEvaluation
{
    private readonly float $reportScore;

    public function __construct(
        float $disciplineScore,
        float $technicalScore,
        float $communicationScore,
        float $reportScore,
        ?string $notes = null
    ) {
        parent::__construct($disciplineScore, $technicalScore, $communicationScore, $notes);
        $this->reportScore = $this->validateScore($reportScore, 'Nilai laporan');
    }

    public static function fromModel(Evaluation $evaluation): self
    {
        return new self(
            disciplineScore: (float) $evaluation->discipline_score,
            technicalScore: (float) $evaluation->technical_score,
            communicationScore: (float) $evaluation->communication_score,
            reportScore: (float) $evaluation->report_score,
            notes: $evaluation->notes,
        );
    }

    public function getReportScore(): float
    {
        return $this->reportScore;
    }

    public function calculateComponentScore(): float
    {
        return $this->roundScore(
            ($this->disciplineScore * 0.20)
            + ($this->technicalScore * 0.30)
            + ($this->communicationScore * 0.20)
            + ($this->reportScore * 0.30)
        );
    }

    public function getWeight(): float
    {
        return 0.50;
    }

    public function getEvaluatorType(): string
    {
        return Evaluation::TYPE_ACADEMIC;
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
            'report_score' => $this->reportScore,
            'component_score' => $this->calculateComponentScore(),
            'weight' => $this->getWeight(),
            'weighted_contribution' => $this->getWeightedContribution(),
            'notes' => $this->notes,
        ];
    }
}

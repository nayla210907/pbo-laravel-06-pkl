<?php

namespace App\Domain\PKL\Evaluations;

use App\Domain\PKL\Contracts\EvaluationInterface;
use App\Domain\PKL\Traits\ValidatesScoreRange;

/**
 * Abstract evaluation base class enforcing 0..100 score invariants and weighted contribution.
 */
abstract class BaseEvaluation implements EvaluationInterface
{
    use ValidatesScoreRange;

    protected readonly float $disciplineScore;

    protected readonly float $technicalScore;

    protected readonly float $communicationScore;

    public function __construct(
        float $disciplineScore,
        float $technicalScore,
        float $communicationScore,
        protected readonly ?string $notes = null
    ) {
        $this->disciplineScore = $this->validateScore($disciplineScore, 'Nilai kedisiplinan');
        $this->technicalScore = $this->validateScore($technicalScore, 'Nilai kemampuan teknis');
        $this->communicationScore = $this->validateScore($communicationScore, 'Nilai komunikasi');
    }

    public function getDisciplineScore(): float
    {
        return $this->disciplineScore;
    }

    public function getTechnicalScore(): float
    {
        return $this->technicalScore;
    }

    public function getCommunicationScore(): float
    {
        return $this->communicationScore;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    /**
     * Final method guaranteeing consistent weighted contribution calculation across all subclasses.
     */
    final public function getWeightedContribution(): float
    {
        return $this->roundScore($this->calculateComponentScore() * $this->getWeight());
    }
}

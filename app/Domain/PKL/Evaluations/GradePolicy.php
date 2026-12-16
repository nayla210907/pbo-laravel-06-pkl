<?php

namespace App\Domain\PKL\Evaluations;

use App\Domain\PKL\Contracts\EvaluationInterface;
use App\Domain\PKL\Exceptions\InvalidScoreException;

/**
 * Final grading policy class providing static calculation and predicate helpers.
 */
final class GradePolicy
{
    public static function convertToGrade(float $finalScore): string
    {
        if ($finalScore < 0.0 || $finalScore > 100.0) {
            throw InvalidScoreException::outOfRange('Nilai akhir', $finalScore);
        }

        return match (true) {
            $finalScore >= 85 => 'A',
            $finalScore >= 80 => 'A-',
            $finalScore >= 75 => 'B+',
            $finalScore >= 70 => 'B',
            $finalScore >= 65 => 'B-',
            $finalScore >= 60 => 'C+',
            $finalScore >= 55 => 'C',
            $finalScore >= 45 => 'D',
            default => 'E',
        };
    }

    public static function convertToPredicate(string $grade): string
    {
        return match ($grade) {
            'A' => 'Sangat Memuaskan',
            'A-', 'B+' => 'Memuaskan',
            'B', 'B-' => 'Baik',
            'C+', 'C' => 'Cukup',
            'D' => 'Kurang',
            default => 'Tidak Lulus',
        };
    }

    /**
     * Polymorphically combines any list of EvaluationInterface implementations.
     *
     * @param  list<EvaluationInterface>  $evaluations
     * @return array<string, mixed>
     */
    public static function summarize(array $evaluations): array
    {
        $totalWeighted = 0.0;
        $totalWeight = 0.0;
        $components = [];

        foreach ($evaluations as $evaluation) {
            $totalWeighted += $evaluation->getWeightedContribution();
            $totalWeight += $evaluation->getWeight();
            $components[$evaluation->getEvaluatorType()] = $evaluation->getScoreBreakdown();
        }

        $isComplete = abs($totalWeight - 1.0) < 0.001;
        $finalScore = $isComplete ? round($totalWeighted, 2) : null;
        $grade = $finalScore !== null ? self::convertToGrade($finalScore) : null;

        return [
            'is_complete' => $isComplete,
            'total_weight' => round($totalWeight, 2),
            'final_score' => $finalScore,
            'grade' => $grade,
            'predicate' => $grade !== null ? self::convertToPredicate($grade) : null,
            'components' => $components,
        ];
    }
}

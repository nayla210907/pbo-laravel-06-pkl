<?php

namespace App\Domain\PKL\Evaluations;

use App\Domain\PKL\Contracts\EvaluationInterface;
use App\Models\Evaluation;
use BadMethodCallException;
use InvalidArgumentException;

/**
 * Demonstrates PHP's idiomatic alternative to Java-style method overloading
 * using __call() dynamic dispatch and union/variadic argument inspection.
 *
 * @method EvaluationInterface build(Evaluation $evaluation)
 * @method EvaluationInterface build(string $type, array $scores, ?string $notes = null)
 * @method EvaluationInterface build(string $type, float $discipline, float $technical, float $communication, float $report = 0.0, ?string $notes = null)
 */
class EvaluationDispatcher
{
    /**
     * @param  array<int, mixed>  $arguments
     */
    public function __call(string $method, array $arguments): mixed
    {
        if ($method !== 'build') {
            throw new BadMethodCallException("Method {$method} tidak tersedia pada ".static::class);
        }

        return $this->dispatchBuild($arguments);
    }

    /**
     * @param  array<int, mixed>  $arguments
     */
    private function dispatchBuild(array $arguments): EvaluationInterface
    {
        $count = count($arguments);

        // Signature 1: build(Evaluation $evaluation)
        if ($count === 1 && $arguments[0] instanceof Evaluation) {
            $model = $arguments[0];

            return $model->evaluator_type === Evaluation::TYPE_ACADEMIC
                ? AcademicEvaluation::fromModel($model)
                : CompanyEvaluation::fromModel($model);
        }

        // Signature 2: build(string $type, array $scores, ?string $notes = null)
        if ($count >= 2 && is_string($arguments[0]) && is_array($arguments[1])) {
            $type = $arguments[0];
            $scores = $arguments[1];
            $notes = isset($arguments[2]) ? (string) $arguments[2] : ($scores['notes'] ?? null);

            return $this->createFromValues(
                type: $type,
                discipline: (float) ($scores['discipline_score'] ?? $scores['discipline'] ?? -1),
                technical: (float) ($scores['technical_score'] ?? $scores['technical'] ?? -1),
                communication: (float) ($scores['communication_score'] ?? $scores['communication'] ?? -1),
                report: (float) ($scores['report_score'] ?? $scores['report'] ?? 0),
                notes: $notes !== null ? (string) $notes : null,
            );
        }

        // Signature 3: build(string $type, float $discipline, float $technical, float $communication, float $report = 0, ?string $notes = null)
        if ($count >= 4 && is_string($arguments[0]) && is_numeric($arguments[1])) {
            return $this->createFromValues(
                type: $arguments[0],
                discipline: (float) $arguments[1],
                technical: (float) $arguments[2],
                communication: (float) $arguments[3],
                report: isset($arguments[4]) && is_numeric($arguments[4]) ? (float) $arguments[4] : 0.0,
                notes: isset($arguments[5]) ? (string) $arguments[5] : null,
            );
        }

        throw new InvalidArgumentException('Kombinasi argumen untuk EvaluationDispatcher::build() tidak valid.');
    }

    private function createFromValues(
        string $type,
        float $discipline,
        float $technical,
        float $communication,
        float $report = 0.0,
        ?string $notes = null
    ): EvaluationInterface {
        return match ($type) {
            Evaluation::TYPE_ACADEMIC => new AcademicEvaluation(
                $discipline,
                $technical,
                $communication,
                $report,
                $notes
            ),
            Evaluation::TYPE_COMPANY => new CompanyEvaluation(
                $discipline,
                $technical,
                $communication,
                $notes
            ),
            default => throw new InvalidArgumentException("Tipe evaluasi tidak dikenali: {$type}"),
        };
    }
}

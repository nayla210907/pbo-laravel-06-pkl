<?php

namespace App\Domain\PKL\Services;

use App\Domain\PKL\Evaluations\EvaluationDispatcher;
use App\Domain\PKL\Participants\Mentor as DomainMentor;
use App\Models\Evaluation;
use App\Models\Mentor as MentorModel;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Coordinates mentor authorization, OOP score calculation, and atomic persistence with audit history.
 */
class EvaluationService
{
    public function __construct(
        private readonly EvaluationDispatcher $dispatcher = new EvaluationDispatcher
    ) {
    }

    /**
     * @param  array<string, mixed>  $scores
     */
    public function submitOrUpdate(
        Registration $registration,
        MentorModel $mentorModel,
        array $scores,
        User $actor
    ): Evaluation {
        // Enforce assignment authorization through Domain Mentor participant
        $domainMentor = DomainMentor::fromModel($mentorModel);
        $domainMentor->ensureCanAccessRegistration($registration->id);

        // Compute component score using overloaded dispatcher (AcademicEvaluation / CompanyEvaluation)
        $domainEvaluation = $this->dispatcher->build($mentorModel->type, $scores);
        $breakdown = $domainEvaluation->getScoreBreakdown();

        return DB::transaction(function () use ($registration, $mentorModel, $actor, $breakdown): Evaluation {
            $existing = Evaluation::query()
                ->where('registration_id', $registration->id)
                ->where('evaluator_type', $mentorModel->type)
                ->first();

            $payload = [
                'mentor_id' => $mentorModel->id,
                'evaluator_user_id' => $actor->id,
                'discipline_score' => $breakdown['discipline_score'],
                'technical_score' => $breakdown['technical_score'],
                'communication_score' => $breakdown['communication_score'],
                'report_score' => $breakdown['report_score'],
                'final_component_score' => $breakdown['component_score'],
                'notes' => $breakdown['notes'],
                'evaluated_at' => now(),
            ];

            if ($existing) {
                $existing->update($payload);

                return $existing->fresh();
            }

            return Evaluation::create(array_merge($payload, [
                'registration_id' => $registration->id,
                'evaluator_type' => $mentorModel->type,
            ]));
        });
    }
}

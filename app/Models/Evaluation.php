<?php

namespace App\Models;

use DomainException;
use InvalidArgumentException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_ACADEMIC = 'academic';

    public const TYPE_COMPANY = 'company';

    protected $fillable = [
        'registration_id',
        'mentor_id',
        'evaluator_user_id',
        'evaluator_type',
        'discipline_score',
        'technical_score',
        'communication_score',
        'report_score',
        'final_component_score',
        'notes',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'discipline_score' => 'float',
            'technical_score' => 'float',
            'communication_score' => 'float',
            'report_score' => 'float',
            'final_component_score' => 'float',
            'evaluated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Evaluation $evaluation): void {
            $scoreFields = [
                'discipline_score' => 'Nilai kedisiplinan',
                'technical_score' => 'Nilai kemampuan teknis',
                'communication_score' => 'Nilai komunikasi',
                'report_score' => 'Nilai laporan',
            ];

            foreach ($scoreFields as $field => $label) {
                $value = $evaluation->{$field};
                if (! is_numeric($value) || $value < 0 || $value > 100) {
                    throw new InvalidArgumentException("{$label} harus berada dalam rentang 0 sampai 100.");
                }
            }

            if (
                $evaluation->final_component_score === null
                || (
                    $evaluation->isDirty(['discipline_score', 'technical_score', 'communication_score', 'report_score', 'evaluator_type'])
                    && ! $evaluation->isDirty('final_component_score')
                )
            ) {
                $evaluation->final_component_score = $evaluation->computeComponentScore();
            }

            $finalScore = $evaluation->final_component_score;
            if (! is_numeric($finalScore) || $finalScore < 0 || $finalScore > 100) {
                throw new InvalidArgumentException('Nilai akhir komponen harus berada dalam rentang 0 sampai 100.');
            }

            if ($evaluation->mentor_id) {
                $mentor = Mentor::find($evaluation->mentor_id);
                $registration = $evaluation->relationLoaded('registration')
                    ? $evaluation->registration
                    : Registration::find($evaluation->registration_id);

                if (! $mentor || ! $registration) {
                    throw new DomainException('Data pembimbing atau pendaftaran PKL tidak ditemukan.');
                }

                if ($mentor->type !== $evaluation->evaluator_type) {
                    throw new DomainException('Jenis pembimbing tidak sesuai dengan tipe penilaian.');
                }

                if (! $mentor->isAssignedToRegistration($registration)) {
                    throw new DomainException('Pembimbing tidak memiliki penugasan untuk menilai mahasiswa ini.');
                }
            }
        });

        static::created(function (Evaluation $evaluation): void {
            $evaluation->histories()->create([
                'changed_by' => Auth::id() ?? $evaluation->evaluator_user_id,
                'discipline_score' => $evaluation->discipline_score,
                'technical_score' => $evaluation->technical_score,
                'communication_score' => $evaluation->communication_score,
                'report_score' => $evaluation->report_score,
                'final_component_score' => $evaluation->final_component_score,
                'previous_scores' => null,
                'notes' => $evaluation->notes,
                'action' => EvaluationHistory::ACTION_CREATED,
                'recorded_at' => now(),
            ]);
        });

        static::updating(function (Evaluation $evaluation): void {
            $trackedFields = [
                'discipline_score',
                'technical_score',
                'communication_score',
                'report_score',
                'final_component_score',
                'notes',
            ];

            if (! $evaluation->isDirty($trackedFields)) {
                return;
            }

            $previousScores = [
                'discipline_score' => (float) $evaluation->getOriginal('discipline_score'),
                'technical_score' => (float) $evaluation->getOriginal('technical_score'),
                'communication_score' => (float) $evaluation->getOriginal('communication_score'),
                'report_score' => (float) $evaluation->getOriginal('report_score'),
                'final_component_score' => (float) $evaluation->getOriginal('final_component_score'),
                'notes' => $evaluation->getOriginal('notes'),
            ];

            $evaluation->histories()->create([
                'changed_by' => Auth::id() ?? $evaluation->evaluator_user_id,
                'discipline_score' => $evaluation->discipline_score,
                'technical_score' => $evaluation->technical_score,
                'communication_score' => $evaluation->communication_score,
                'report_score' => $evaluation->report_score,
                'final_component_score' => $evaluation->final_component_score,
                'previous_scores' => $previousScores,
                'notes' => $evaluation->notes,
                'action' => EvaluationHistory::ACTION_UPDATED,
                'recorded_at' => now(),
            ]);
        });
    }

    public function computeComponentScore(): float
    {
        if ($this->evaluator_type === self::TYPE_ACADEMIC) {
            return round(
                ($this->discipline_score * 0.20)
                + ($this->technical_score * 0.30)
                + ($this->communication_score * 0.20)
                + ($this->report_score * 0.30),
                2
            );
        }

        return round(
            ($this->discipline_score * 0.30)
            + ($this->technical_score * 0.45)
            + ($this->communication_score * 0.25),
            2
        );
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_user_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(EvaluationHistory::class)->orderByDesc('recorded_at')->orderByDesc('id');
    }

    public function scopeForMentor(Builder $query, Mentor $mentor): Builder
    {
        return $query->whereHas('registration', function (Builder $registrationQuery) use ($mentor) {
            $registrationQuery->forMentor($mentor);
        });
    }
}

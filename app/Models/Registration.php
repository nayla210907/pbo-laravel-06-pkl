<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registration extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'registration_code',
        'student_id',
        'company_id',
        'academic_mentor_id',
        'company_mentor_id',
        'title',
        'proposal_summary',
        'start_date',
        'end_date',
        'target_logbook_count',
        'document_path',
        'status',
        'admin_notes',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'target_logbook_count' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Registration $registration): void {
            if ($registration->start_date && $registration->end_date && $registration->end_date->lt($registration->start_date)) {
                throw new DomainException('Tanggal selesai PKL tidak boleh lebih awal dari tanggal mulai.');
            }

            if (in_array($registration->status, [self::STATUS_PENDING, self::STATUS_APPROVED], true)) {
                $duplicateExists = static::query()
                    ->where('student_id', $registration->student_id)
                    ->whereIn('status', [self::STATUS_PENDING, self::STATUS_APPROVED])
                    ->when($registration->exists, fn (Builder $q) => $q->whereKeyNot($registration->getKey()))
                    ->exists();

                if ($duplicateExists) {
                    throw new DomainException('Mahasiswa tidak dapat memiliki lebih dari satu pendaftaran berstatus pending atau approved secara bersamaan.');
                }
            }

            if ($registration->academic_mentor_id) {
                $academicMentor = Mentor::find($registration->academic_mentor_id);
                if (! $academicMentor || ! $academicMentor->isAcademic()) {
                    throw new DomainException('Pembimbing kampus yang dipilih tidak valid.');
                }
            }

            if ($registration->company_mentor_id) {
                $companyMentor = Mentor::find($registration->company_mentor_id);
                if (! $companyMentor || ! $companyMentor->isCompany()) {
                    throw new DomainException('Pembimbing perusahaan yang dipilih tidak valid.');
                }
            }

            $becomingApproved = $registration->status === self::STATUS_APPROVED
                && (! $registration->exists || $registration->getOriginal('status') !== self::STATUS_APPROVED);

            if ($becomingApproved) {
                $company = Company::find($registration->company_id);
                if (! $company || ! $company->hasAvailableQuota()) {
                    throw new DomainException('Kuota perusahaan untuk mahasiswa PKL aktif sudah penuh atau perusahaan tidak aktif.');
                }
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function academicMentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class, 'academic_mentor_id');
    }

    public function companyMentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class, 'company_mentor_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function academicEvaluation(): HasOne
    {
        return $this->hasOne(Evaluation::class)
            ->where('evaluator_type', Evaluation::TYPE_ACADEMIC);
    }

    public function companyEvaluation(): HasOne
    {
        return $this->hasOne(Evaluation::class)
            ->where('evaluator_type', Evaluation::TYPE_COMPANY);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeForMentor(Builder $query, Mentor $mentor): Builder
    {
        if ($mentor->isAcademic()) {
            return $query->where('academic_mentor_id', $mentor->id);
        }

        if ($mentor->isCompany()) {
            return $query->where('company_mentor_id', $mentor->id);
        }

        return $query->whereRaw('1 = 0');
    }

    public function calculateCombinedScore(): ?float
    {
        $academic = $this->academicEvaluation;
        $company = $this->companyEvaluation;

        if (! $academic || ! $company) {
            return null;
        }

        return round(($academic->final_component_score * 0.5) + ($company->final_component_score * 0.5), 2);
    }

    public static function determineGrade(?float $score): ?string
    {
        if ($score === null) {
            return null;
        }

        return match (true) {
            $score >= 85 => 'A',
            $score >= 80 => 'A-',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'B-',
            $score >= 60 => 'C+',
            $score >= 55 => 'C',
            $score >= 45 => 'D',
            default => 'E',
        };
    }
}

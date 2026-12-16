<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mentor extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_ACADEMIC = 'academic';

    public const TYPE_COMPANY = 'company';

    protected $fillable = [
        'user_id',
        'company_id',
        'nip_or_code',
        'type',
        'expertise',
        'phone',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function academicRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'academic_mentor_id');
    }

    public function companyRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'company_mentor_id');
    }

    public function assignedRegistrations(): HasMany
    {
        return $this->isCompany()
            ? $this->companyRegistrations()
            : $this->academicRegistrations();
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function isAcademic(): bool
    {
        return $this->type === self::TYPE_ACADEMIC;
    }

    public function isCompany(): bool
    {
        return $this->type === self::TYPE_COMPANY;
    }

    public function isAssignedToRegistration(Registration $registration): bool
    {
        if ($this->isAcademic()) {
            return (int) $registration->academic_mentor_id === (int) $this->id;
        }

        if ($this->isCompany()) {
            return (int) $registration->company_mentor_id === (int) $this->id;
        }

        return false;
    }

    public function isAssignedToStudent(int $studentId): bool
    {
        return $this->assignedRegistrations()
            ->where('student_id', $studentId)
            ->exists();
    }
}

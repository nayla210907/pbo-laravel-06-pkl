<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nim',
        'study_program',
        'faculty',
        'batch_year',
        'semester',
        'phone',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'batch_year' => 'integer',
            'semester' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function activeRegistration(): HasOne
    {
        return $this->hasOne(Registration::class)
            ->where('status', Registration::STATUS_APPROVED)
            ->latestOfMany();
    }

    public function latestRegistration(): HasOne
    {
        return $this->hasOne(Registration::class)->latestOfMany();
    }

    public function activeOrPendingRegistration(): ?Registration
    {
        return $this->registrations()
            ->whereIn('status', [Registration::STATUS_PENDING, Registration::STATUS_APPROVED])
            ->latest()
            ->first();
    }

    public function canCreateRegistration(): bool
    {
        return $this->activeOrPendingRegistration() === null;
    }

    public function scopeAssignedToMentor(Builder $query, Mentor $mentor): Builder
    {
        return $query->whereHas('registrations', function (Builder $registrationQuery) use ($mentor) {
            $registrationQuery->forMentor($mentor);
        });
    }
}

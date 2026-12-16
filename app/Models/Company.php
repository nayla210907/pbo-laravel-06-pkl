<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'industry_sector',
        'address',
        'phone',
        'email',
        'contact_person',
        'quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function mentors(): HasMany
    {
        return $this->hasMany(Mentor::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->registrations()->where('status', Registration::STATUS_APPROVED);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeWithActiveRegistrationsCount(Builder $query): Builder
    {
        return $query->withCount([
            'registrations as active_registrations_count' => fn (Builder $q) => $q->where('status', Registration::STATUS_APPROVED),
        ]);
    }

    public function usedQuota(): int
    {
        if (array_key_exists('active_registrations_count', $this->attributes)) {
            return (int) $this->attributes['active_registrations_count'];
        }

        return $this->activeRegistrations()->count();
    }

    public function remainingQuota(): int
    {
        return max(0, $this->quota - $this->usedQuota());
    }

    public function hasAvailableQuota(): bool
    {
        return $this->is_active && $this->remainingQuota() > 0;
    }
}

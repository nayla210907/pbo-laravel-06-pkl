<?php

namespace App\Models;

use InvalidArgumentException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Logbook extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REVISION = 'revision';

    protected $fillable = [
        'registration_id',
        'activity_date',
        'activity_title',
        'description',
        'hours',
        'evidence_path',
        'status',
        'mentor_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'hours' => 'float',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Logbook $logbook): void {
            if ($logbook->hours <= 0 || $logbook->hours > 24) {
                throw new InvalidArgumentException('Jam kegiatan logbook harus berada di antara 0.1 hingga 24 jam.');
            }
        });
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeForMentor(Builder $query, Mentor $mentor): Builder
    {
        return $query->whereHas('registration', function (Builder $registrationQuery) use ($mentor) {
            $registrationQuery->forMentor($mentor);
        });
    }
}

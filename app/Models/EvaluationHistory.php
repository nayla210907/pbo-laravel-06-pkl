<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationHistory extends Model
{
    use HasFactory;

    public const ACTION_CREATED = 'created';

    public const ACTION_UPDATED = 'updated';

    protected $fillable = [
        'evaluation_id',
        'changed_by',
        'discipline_score',
        'technical_score',
        'communication_score',
        'report_score',
        'final_component_score',
        'previous_scores',
        'notes',
        'action',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'discipline_score' => 'float',
            'technical_score' => 'float',
            'communication_score' => 'float',
            'report_score' => 'float',
            'final_component_score' => 'float',
            'previous_scores' => 'array',
            'recorded_at' => 'datetime',
        ];
    }

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

<?php

namespace App\Http\Requests\Pembimbing;

use App\Models\Logbook;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewLogbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->isPembimbing() || $this->user()?->isAdmin()) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([Logbook::STATUS_APPROVED, Logbook::STATUS_REVISION])],
            'mentor_notes' => [
                'nullable',
                Rule::requiredIf(fn () => $this->input('status') === Logbook::STATUS_REVISION),
                'string',
                'max:1000',
            ],
        ];
    }
}

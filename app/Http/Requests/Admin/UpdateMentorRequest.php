<?php

namespace App\Http\Requests\Admin;

use App\Models\Mentor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMentorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $mentor = $this->route('mentor');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($mentor->user_id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'nip_or_code' => ['required', 'string', 'max:50', Rule::unique('mentors', 'nip_or_code')->ignore($mentor->id)],
            'type' => ['required', Rule::in([Mentor::TYPE_ACADEMIC, Mentor::TYPE_COMPANY])],
            'company_id' => [
                'nullable',
                Rule::requiredIf(fn () => $this->input('type') === Mentor::TYPE_COMPANY),
                'exists:companies,id',
            ],
            'expertise' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}

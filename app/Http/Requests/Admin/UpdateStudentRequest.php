<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
        $student = $this->route('student');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'nim' => ['required', 'string', 'max:30', Rule::unique('students', 'nim')->ignore($student->id)],
            'study_program' => ['required', 'string', 'max:100'],
            'faculty' => ['nullable', 'string', 'max:100'],
            'batch_year' => ['required', 'integer', 'min:2015', 'max:2035'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}

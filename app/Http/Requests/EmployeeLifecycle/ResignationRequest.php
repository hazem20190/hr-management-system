<?php

namespace App\Http\Requests\EmployeeLifecycle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResignationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id' => 'required|integer|exists:employees,id',
            'resignation_date' => 'required|date',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'last_working_day' => 'required|date|after_or_equal:resignation_date',
            'status' => 'required|string|in:pending,approved,rejected,completed',
            'exit_interview' => 'boolean',
            'interview_date' => 'required|date|after_or_equal:resignation_date',
            'exit_feedback' => 'nullable|string|max:1000',
        ];
    }
}

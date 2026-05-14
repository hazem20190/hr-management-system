<?php

namespace App\Http\Requests\EmployeeLifecycle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TerminationRequest extends FormRequest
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
            'termination_type' => 'required|string|in:voluntary,involuntary,layoff,retirement,contract_completion,probation_failure,misconduct,performance_issues',
            'notice_date' => 'required|date',
            'termination_date' => 'required|date|after_or_equal:notice_date',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'status' => 'required|string|in:planned,in_progress,completed',
            'exit_interview' => 'nullable|boolean',
            'interview_date' => 'nullable|date|after_or_equal:notice_date|required_if:exit_interview,true',
            'exit_feedback' => 'nullable|string|max:1000',
        ];
    }
}
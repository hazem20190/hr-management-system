<?php

namespace App\Http\Requests\recruitment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CandidateOnboardingRequest extends FormRequest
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
            'employee_id'               => 'required|integer|exists:employees,id',
            'buddy_employee_id'         => 'required|integer|exists:employees,id|different:employee_id',
            'onboarding_checklist_id'   => 'required|integer|exists:onboarding_checklists,id',
            'start_date'                => 'required|date',
            'status'                    => 'nullable|string|in:pending,in_progress,completed',
        ];
    }
}
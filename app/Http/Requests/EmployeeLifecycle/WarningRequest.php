<?php

namespace App\Http\Requests\EmployeeLifecycle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class WarningRequest extends FormRequest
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
            'manager_id' => 'required|integer|exists:users,id',
            'warning_type' => 'required|string|in:attendance,performance,conduct,policy_violation,safety,communication,insubordination,confidentiality',
            'subject' => 'required|string|max:255',
            'severity' => 'required|string|in:verbal,written,final',
            'warning_date' => 'required|date',
            'description' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'expiry_date' => 'nullable|date|after_or_equal:warning_date',
            'has_improvement' => 'boolean|required_with:improvement_plan,improvement_start_date',
            'improvement_plan' => 'nullable|string|max:1000|required_with:has_improvement',
            'improvement_start_date' => 'nullable|date|after_or_equal:warning_date|required_with:has_improvement',
            'improvement_end_date' => 'nullable|date|after_or_equal:improvement_start_date',
            'status' => 'required|string|in:draft,issued,acknowledged,expired',
            'acknowledged_date' => 'nullable|date',
            'reason' => 'nullable|string|max:1000',
        ];
    }
}
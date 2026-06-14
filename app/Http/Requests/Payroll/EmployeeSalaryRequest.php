<?php

namespace App\Http\Requests\Payroll;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeSalaryRequest extends FormRequest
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
            'employee_id'           => 'required|integer|exists:employees,id',
            'basic_salary'          => 'nullable|numeric|min:0',
            'status'                => 'required|string|in:active,inactive',
            'notes'                 => 'nullable|string|max:1000',
            'component_ids'         => 'array',
            'component_ids.*'       => 'nullable|integer|exists:salary_components,id',
        ];
    }
}
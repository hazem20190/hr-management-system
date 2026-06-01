<?php

namespace App\Http\Requests\Training;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeTrainingRequest extends FormRequest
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
            'training_program_id'   => 'required|integer|exists:training_programs,id',
            'status'                => 'required|string|in:assigned,in_progress,completed,failed',
            'start_date'            => 'required|date',
            'end_date'              => 'required_with:score|nullable|date|after_or_equal:start_date|before_or_equal:today',
            'certification_path'    => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'score'                 => 'required_with:is_passed|nullable|numeric|min:0|max:100',
            'is_passed'             => 'boolean|nullable',
            'feedback'              => 'nullable|string|max:1000',
            'notes'                 => 'nullable|string|max:1000',
        ];
    }
}
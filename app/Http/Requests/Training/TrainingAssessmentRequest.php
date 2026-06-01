<?php

namespace App\Http\Requests\Training;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TrainingAssessmentRequest extends FormRequest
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
            'training_program_id'   => 'required|integer|exists:training_programs,id',
            'name'                  => 'required|string|max:255',
            'description'           => 'nullable|string|max:1000',
            'assessment_type'       => 'required|string|in:quiz,practical,presentation',
            'score'                 => 'required|integer|min:0',
            'assessment_criteria'   => 'nullable|string|max:1000',
        ];
    }
}
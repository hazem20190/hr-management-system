<?php

namespace App\Http\Requests\Training;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TrainingProgramRequest extends FormRequest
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
            'name'              => 'required|string|max:255',
            'training_type_id'  => 'required|integer|exists:training_types,id',
            'description'       => 'nullable|string|max:1000',
            'duration'          => 'required|integer|min:0',
            'cost'              => 'nullable|numeric|min:0',
            'capacity'          => 'required|integer|min:0',
            'status'            => 'required|string|in:draft,active,completed,cancelled',
            'material_path'     => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'prerequisites'     => 'nullable|string|max:1000',
            'enrollment_type'   => 'nullable|string|in:mandatory,self_enrollment',
        ];
    }
}
<?php

namespace App\Http\Requests\Training;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TrainingSessionRequest extends FormRequest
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
            'name'                  => 'nullable|string|max:255',
            'start_date'            => 'required|date',
            'end_date'              => 'required|date|after_or_equal:start_date',
            'location_type'         => 'required|string|in:physical,virtual',
            'location'              => 'required|string|max:255',
            'meeting_link'          => 'required|url|max:255',
            'status'                => 'required|string|in:scheduled,in_progress,completed,cancelled',
            'notes'                 => 'nullable|string|max:1000',
            'is_recurring'          => 'boolean|nullable',
            'trainer_ids'           => 'array',
            'trainer_ids.*'         => 'required|integer|exists:employees,id',
        ];
    }
}
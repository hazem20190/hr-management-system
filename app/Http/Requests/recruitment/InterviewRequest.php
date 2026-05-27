<?php

namespace App\Http\Requests\recruitment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InterviewRequest extends FormRequest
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
            'candidate_id'              => 'required|integer|exists:candidates,id',
            'user_id'                   => 'required|integer|exists:users,id',
            'interview_round_id'        => 'required|integer|exists:interview_rounds,id',
            'interview_type_id'         => 'required|integer|exists:interview_types,id',
            'interview_date'            => 'required|date',
            'interview_time'            => 'required|date_format:H:i',
            'interview_duration'        => 'required|numeric|min:0',
            'location'                  => 'nullable|string|max:255',
            'meeting_link'              => 'nullable|url|max:255',
        ];
    }
}
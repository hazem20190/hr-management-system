<?php

namespace App\Http\Requests\recruitment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InterviewFeedbackRequest extends FormRequest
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
            'interview_id'          => 'required|integer|exists:interviews,id',
            'technical_rating'      => 'required|integer|min:1|max:5',
            'communication_rating'  => 'required|integer|min:1|max:5',
            'cultural_fit_rating'   => 'required|integer|min:1|max:5',
            'recommendation'        => 'required|string|in:strong_hire,hire,maybe,reject,strong_reject',
            'strengths'             => 'required|string|max:1000',
            'weaknesses'            => 'nullable|string|max:1000',
            'comments'              => 'nullable|string|max:1000',
        ];
    }
}
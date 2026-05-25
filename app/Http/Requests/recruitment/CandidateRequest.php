<?php

namespace App\Http\Requests\recruitment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CandidateRequest extends FormRequest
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
            'job_posting_id'            => 'required|integer|exists:job_postings,id',
            'candidate_source_id'       => 'required|integer|exists:candidate_sources,id',
            'name'                      => 'required|string|max:255',
            'email'                     => 'nullable|email|max:255|unique:candidates,email,' . $this->route('id'),
            'phone'                     => 'nullable|string|max:30',
            'address'                   => 'nullable|string|max:255',
            'city'                      => 'nullable|string|max:100',
            'state'                     => 'nullable|string|max:100',
            'country'                   => 'required|string|max:100',
            'zip_code'                  => 'nullable|string|max:20',
            'experience'                => 'required|numeric|min:0',
            'current_salary'            => 'required|numeric|min:0',
            'expected_salary'           => 'required|numeric|min:0',
            'notice_period'             => 'required|numeric|min:0',
            'gender'                    => 'nullable|in:male,female',
            'date_of_birth'             => 'nullable|date',
            'document_path'             => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'terms_and_conditions'      => 'boolean|nullable',
            'status'                    => 'nullable|in:new,screening,interview,offer,hired,rejected',
            'answers'                   => 'nullable|array',
            'answers.*'                 => 'nullable|string|max:500',
        ];
    }
}

<?php

namespace App\Http\Requests\recruitment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class JobPostingRequest extends FormRequest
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
            'name'                  => 'required|string|max:255',
            'job_type_id'           => 'required|integer|exists:job_types,id',
            'job_location_id'       => 'required|integer|exists:job_locations,id',
            'branch_id'             => 'required|integer|exists:branches,id',
            'department_id'         => 'nullable|integer|exists:departments,id',
            'priority'              => 'required|string|in:low,medium,high',
            'skills'                => 'required|array',
            'start_date'            => 'required|date',
            'end_date'              => 'required|date|after_or_equal:start_date',
            'job_application'       => 'required|string|in:existing_link,custom_link',
            'application_url'       => 'nullable|url|max:255|required_if:job_application,custom_link',
            'number_of_positions'   => 'required|numeric|min:1',
            'featured_job'          => 'nullable|boolean',
            'min_experience'        => 'required|numeric|min:0',
            'max_experience'        => 'required|numeric|min:0',
            'min_salary'            => 'required|numeric|min:0',
            'max_salary'            => 'required|numeric|min:0|gte:min_salary',
            'description'           => 'required|string|max:10000',
            'requirements'          => 'required|string|max:10000',
            'benefits'              => 'required|string|max:10000',
            'gender'                => 'nullable|boolean',
            'date_of_birth'         => 'nullable|boolean',
            'cover_letter'          => 'nullable|boolean',
            'terms_and_conditions'  => 'nullable|boolean',
            'questions'             => 'nullable|array',
            'questions.*'           => 'nullable|integer|exists:questions,id',
            'status'                => 'nullable|string|in:draft,published,closed',
        ];
    }
}
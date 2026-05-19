<?php

namespace App\Http\Requests\organization_structure;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', Rule::unique('announcements', 'name')->ignore($this->route('id'))],
            'category' => 'required|in:company_news,policy_updates,events,hr,it_updates',
            'description' => 'required|string|max:1000',
            'content' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'featured_announcement' => 'nullable|boolean',
            'high_priority' => 'nullable|boolean',
            'company_wide_announcement' => 'nullable|boolean',
            'branch_id' => 'nullable|integer|exists:branches,id|required_if:company_wide_announcement,false|prohibited_if:company_wide_announcement,true',
            'department_id' => 'nullable|integer|exists:departments,id|required_with:branch_id|prohibited_if:company_wide_announcement,true',
        ];
    }
}

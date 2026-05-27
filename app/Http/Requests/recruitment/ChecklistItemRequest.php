<?php

namespace App\Http\Requests\recruitment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChecklistItemRequest extends FormRequest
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
            'onboarding_checklist_id'   => 'required|integer|exists:onboarding_checklists,id',
            'name'                      => ['required', 'string', 'max:255', Rule::unique('checklist_Items', 'name')->ignore($this->route('id'))],
            'description'               => 'nullable|string|max:1000',
            'category'                  => 'required|string|in:documentation,it_setup,training,hr,facilities,other',
            'required'                  => 'boolean'
        ];
    }
}
<?php

namespace App\Http\Requests\Payroll;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalaryComponentRequest extends FormRequest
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
            'name'                  => ['required', 'string', 'max:255', Rule::unique('salary_components', 'name')->ignore($this->route('id'))],
            'description'           => 'nullable|string|max:1000',
            'type'                  => 'required|string|in:earning,deduction',
            'calculation_type'      => 'required|string|in:fixed,percentage',
            'fixed_amount'          => 'required_if:calculation_type,fixed|nullable|numeric|min:0',
            'percentage_of_basic'   => 'required_if:calculation_type,percentage|nullable|numeric|min:0',
            'status'                => 'required|string|in:active,inactive',
        ];
    }

    // protected function prepareForValidation()
    // {
    //     if ($this->calculation_type == 'fixed') {
    //         $this->merge([
    //             'percentage_of_basic' => null
    //         ]);
    //     }
    //     if ($this->calculation_type == 'percentage') {
    //         $this->merge([
    //             'fixed_amount' => null
    //         ]);
    //     }
    // }
}
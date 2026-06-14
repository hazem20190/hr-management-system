<?php

namespace App\Http\Requests\Payroll;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PayrollRunRequest extends FormRequest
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
            'name'              => ['required', 'string', 'max:255', Rule::unique('payroll_runs', 'id')->ignore($this->route('id'))],
            'payroll_frequency' => 'required|string|in:weekly,bi_weekly,monthly',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'pay_date'         => 'required|date|after_or_equal:end_date',
            'description'       => 'nullable|string|max:1000',
            'status'            => 'required|string|in:draft,completed',
        ];
    }
}

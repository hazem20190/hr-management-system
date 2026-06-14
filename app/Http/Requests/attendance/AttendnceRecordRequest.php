<?php

namespace App\Http\Requests\attendance;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AttendnceRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id'   => 'required|integer|exists:employees,id',
            'date'          => 'required|date',
            'clockin'       => 'nullable|date_format:H:i',
            'clockout'      => 'nullable|date_format:H:i|after:clockin',
            'notes'         => 'nullable|string|max:1000',
        ];
    }
}
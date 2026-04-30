<?php

namespace App\Http\Requests\employee;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeAttachStoreRequest extends FormRequest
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
            'path' => 'nullable|string',
            'employee_id' => 'nullable|integer|exists:employee,id',
            'type' => 'nullable|string',
            'expired_date' => 'nullable|date',
            'status' => 'nullable,in:active,inactive',
            'approval_status' => 'nullable,in:verified,pending,rejected',
        ];
    }
}

<?php

namespace App\Http\Requests\employee;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeUpdateRequest extends FormRequest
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
            // Personal
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:employees,code,'. $this->route('id'),
            'username' => 'nullable|string|max:255|unique:employees,username,'. $this->route('id'),
            'email' => 'nullable|email|max:255|unique:employees,email,'. $this->route('id'),
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:30',
            'gender' => ['required', Rule::in(['male', 'female'])],
            'date_of_birth' => 'nullable|date',
            'profile_image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Address
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',

            // Emergency Contact
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relation' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:30',

            // Employment
            'employment_type' => ['nullable', 'string', Rule::in(['full_time', 'part_time', 'contract', 'intern'])],
            'date_of_joing' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'login_status' => 'nullable|integer|in:0,1',
            'status' => ['required', Rule::in(['active', 'inactive', 'probation', 'terminated'])],

            // Relations
            'branch_id' => 'nullable|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'designation_id' => 'nullable|exists:designations,id',

            // Bank
            'bank_name' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'swift_code' => 'nullable|string|max:50',
            'bank_branch_name' => 'nullable|string|max:255',

            // Tax
            'tax_id' => 'nullable|string|max:100',

            // Attachments
            'attachments' => 'nullable|array',
            'attachments.*.path' => 'nullable|file|max:2048',
            'attachments.*.type' => 'nullable|string',
            'attachments.*.expired_date' => 'nullable|date',
            'attachments.*.status' => 'nullable|in:active,inactive',
            'attachments.*.approval_status' => 'nullable|in:verified,pending,rejected',
        ];
    }
}

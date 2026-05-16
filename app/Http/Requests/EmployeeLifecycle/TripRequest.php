<?php

namespace App\Http\Requests\EmployeeLifecycle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TripRequest extends FormRequest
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
            'employee_id'           => 'required|integer|exists:employees,id',
            'purpose'               => 'required|string|max:255',
            'destination'           => 'required|string|max:255',
            'start_date'            => 'required|date',
            'end_date'              => 'required|date|after_or_equal:start_date',
            'description'           => 'nullable|string|max:1000',
            'expected_outcomes'     => 'nullable|string|max:1000',
            'document_path'         => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'advance_amount'        => 'nullable|numeric|min:0',
            'status'                => 'nullable|string|in:planned,ongoing,completed,cancelled',
            'advance_status'        => 'nullable|string|in:requested,approved,paid,reconciled',
            'reimbursement_status'  => 'nullable|string|in:pending,approved,paid',
            'trip_report'           => 'nullable|string|max:1000',
        ];
    }
}
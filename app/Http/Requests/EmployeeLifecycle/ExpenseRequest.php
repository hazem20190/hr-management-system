<?php

namespace App\Http\Requests\EmployeeLifecycle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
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
            'employee_id'   => 'required|integer|exists:employees,id',
            'trip_id'       => 'required|integer|exists:trips,id',
            'expense_type'  => 'required|string|in:transportation,accommodation,meals,registration_fees,entertainment,miscellaneous',
            'expense_date'  => 'required|date',
            'amount'        => 'required|numeric|min:0',
            'currency'      => 'required|string|in:USD,EUR,GBP,AED,SAR,EGP,KWD,QAR,OMR,BHD,JOD,INR,CAD,AUD,SGD',
            'description'   => 'nullable|string|max:1000',
            'receipt_path'  => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'reimbursable'  => 'boolean',
            'status'        => 'nullable|string|in:pending,approved,rejected',

        ];
    }
}
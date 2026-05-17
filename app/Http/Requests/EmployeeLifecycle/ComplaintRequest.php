<?php

namespace App\Http\Requests\EmployeeLifecycle;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ComplaintRequest extends FormRequest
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
            'complainant_id'            => 'required|integer|exists:employees,id',

            'againstable'               => ['required', 'string', function ($attribute, $value, $fail) {

                $parts = explode(',', $value);

                if (count($parts) != 2) {
                    $fail(translate('The value is invalid'));
                    return;
                }

                [$id, $type] = $parts;
                $allowedType = [\App\Models\User::class, \App\Models\employee\Employee::class];

                if (!in_array($type, $allowedType)) {
                    $fail(translate('Type is not allowed'));
                    return;
                }
                if ($type == \App\Models\employee\Employee::class && $id == $this->input('complainant_id')) {
                    $fail(translate('Don\'t complain about yourself'));
                    return;
                }
                if (!$type::find($id)) {
                    $fail(translate('Record not found'));
                    return;
                }
            }],

            'complaint_type' => 'required|string|in:harassment,discrimination,workplace_conditions,bullying,unfair_treatment,compensation_issues,work_schedule,safety_concerns,ethics_violation,management_issues',
            'subject'                   => 'required|string|max:255',
            'complaint_date'            => 'required|date',
            'description'               => 'required|string|max:1000',
            'document_path'             => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'anonymous'                 => 'boolean',
            'status'                    => 'nullable|string|in:submitted,under_investigation,resolved,dismissed',
            'assigned_to_id'            => 'nullable|integer|exists:users,id',
            'resolution_deadline_date'  => 'nullable|date|after_or_equal:complaint_date',
            'investigation_notes'       => 'nullable|string|max:1000',
            'resolution_action'         => 'nullable|string|max:1000',
            'resolution_date'           => 'nullable|date|after_or_equal:complaint_date',
            'follow_up_action'          => 'nullable|string|max:1000',
            'follow_up_date'            => 'nullable|date|after_or_equal:complaint_date',
            'feedback'                  => 'nullable|string|max:1000',
        ];
    }
}
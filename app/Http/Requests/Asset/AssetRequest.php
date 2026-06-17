<?php

namespace App\Http\Requests\Asset;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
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
            'name'                  => ['required', 'string', 'max:256', Rule::unique('assets', 'name')->ignore($this->route('id'))],
            'asset_type_id'         => 'required|integer|exists:asset_types,id',
            'serial_number'         => 'required|string|max:256',
            'code'                  => 'required|string|max:256',
            'purchase_date'         => 'required|date',
            'purchase_cost'         => 'required|numeric|min:0',
            'status'                => 'required|in:available,assigned,under_maintenance,disposed',
            'condition'             => 'required|in:new,good,fair,poor',
            'description'           => 'nullable|string|max:1000',
            'location'              => 'required|string|max:256',
            'supplier'              => 'nullable|string|max:256',
            'warranty_information'  => 'nullable|string|max:256',
            'warranty_exp_date'     => 'nullable|date|after:purchase_date',
            'image'                 => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
            'document'              => 'nullable|file|mimes:pdf,docx|max:2048',
            'depreciation'          => 'nullable|in:no_depreciation,straight_line,reducing_balance',
            'useful_life'           => 'nullable|integer|min:1',
            'salvage_value'         => 'nullable|numeric|min:0',
        ];
    }
}
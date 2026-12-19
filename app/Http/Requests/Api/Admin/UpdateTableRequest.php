<?php

namespace App\Http\Requests\Api\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'table_number' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('tables', 'table_number')->ignore($this->route('table')),
            ],
            'name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'qr_token' => [
                'sometimes',
                'required',
                'string',
                'max:64',
                Rule::unique('tables', 'qr_token')->ignore($this->route('table')),
            ],
            'is_active' => ['sometimes', 'required', 'boolean'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}

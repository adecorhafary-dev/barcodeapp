<?php

namespace App\Http\Requests\Api\Admin;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'nullable',
                'required_without:payment_status',
                Rule::enum(OrderStatus::class),
            ],
            'payment_status' => [
                'nullable',
                'required_without:status',
                Rule::enum(OrderPaymentStatus::class),
            ],
        ];
    }
}

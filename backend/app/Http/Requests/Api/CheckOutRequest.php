<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CheckOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('checkout.perform');
    }

    public function rules(): array
    {
        return [
            'payment_amount' => ['sometimes', 'integer', 'min:0'],
            'payment_method' => ['required_with:payment_amount', 'in:cash,card,bank_transfer,mobile_money'],
        ];
    }
}

<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('checkin.perform');
    }

    public function rules(): array
    {
        return [
            'room_ids' => ['sometimes', 'array'],
            'room_ids.*' => ['exists:rooms,id'],
            'deposit_amount' => ['sometimes', 'integer', 'min:0'],
            'deposit_method' => ['required_with:deposit_amount', 'in:cash,card,bank_transfer,mobile_money'],
        ];
    }
}

<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('reservation.update');
    }

    public function rules(): array
    {
        return [
            'check_in_date' => ['sometimes', 'date'],
            'check_out_date' => ['sometimes', 'date', 'after:check_in_date'],
            'adults' => ['sometimes', 'integer', 'min:1'],
            'children' => ['sometimes', 'integer', 'min:0'],
            'rate_plan_id' => ['sometimes', 'exists:rate_plans,id'],
            'source' => ['sometimes', 'in:walk_in,website,ota,corporate,phone,email'],
            'special_requests' => ['sometimes', 'string', 'max:1000'],
            'notes' => ['sometimes', 'string', 'max:1000'],
        ];
    }
}

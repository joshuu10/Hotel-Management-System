<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('reservation.create');
    }

    public function rules(): array
    {
        return [
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_ids' => ['sometimes', 'array'],
            'room_ids.*' => ['exists:rooms,id'],
            'guest_ids' => ['required', 'array', 'min:1'],
            'guest_ids.*' => ['exists:guests,id'],
            'adults' => ['required', 'integer', 'min:1'],
            'children' => ['integer', 'min:0'],
            'rate_plan_id' => ['sometimes', 'exists:rate_plans,id'],
            'override_rate' => ['sometimes', 'integer', 'min:0'],
            'source' => ['sometimes', 'in:walk_in,website,ota,corporate,phone,email'],
            'special_requests' => ['sometimes', 'string', 'max:1000'],
            'is_group_booking' => ['sometimes', 'boolean'],
            'group_name' => ['sometimes', 'string', 'max:255'],
            'notes' => ['sometimes', 'string', 'max:1000'],
        ];
    }
}

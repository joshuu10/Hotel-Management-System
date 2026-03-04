<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'confirmation_number' => $this->confirmation_number,
            'status' => $this->status,
            'source' => $this->source,
            'check_in_date' => $this->check_in_date->format('Y-m-d'),
            'check_out_date' => $this->check_out_date->format('Y-m-d'),
            'adults' => $this->adults,
            'children' => $this->children,
            'total_nights' => $this->total_nights,
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'balance' => $this->balance,
            'rate_plan' => $this->whenLoaded('ratePlan'),
            'guests' => GuestResource::collection($this->whenLoaded('guests')),
            'rooms' => ReservationRoomResource::collection($this->whenLoaded('reservationRooms')),
            'folio' => new FolioResource($this->whenLoaded('folio')),
            'special_requests' => $this->special_requests,
            'is_group_booking' => $this->is_group_booking,
            'group_name' => $this->group_name,
            'notes' => $this->notes,
            'created_by' => $this->whenLoaded('createdBy'),
            'created_at' => $this->created_at,
        ];
    }
}

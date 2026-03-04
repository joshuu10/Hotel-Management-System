<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationRoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_id' => $this->room_id,
            'room' => new RoomResource($this->whenLoaded('room')),
            'room_type' => new RoomTypeResource($this->whenLoaded('roomType')),
            'rate_per_night' => $this->rate_per_night,
            'total_amount' => $this->total_amount,
        ];
    }
}

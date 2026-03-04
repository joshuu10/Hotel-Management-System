<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'floor' => $this->floor,
            'status' => $this->status,
            'housekeeping_status' => $this->housekeeping_status,
            'room_type' => new RoomTypeResource($this->whenLoaded('roomType')),
            'notes' => $this->notes,
        ];
    }
}

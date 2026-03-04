<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'max_occupancy' => $this->max_occupancy,
            'base_price' => $this->base_price,
            'amenities' => $this->amenities,
            'images' => $this->images,
            'size_sqm' => $this->size_sqm,
            'is_active' => $this->is_active,
        ];
    }
}

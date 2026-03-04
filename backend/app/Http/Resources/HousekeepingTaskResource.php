<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HousekeepingTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room' => $this->whenLoaded('room', function () {
                return [
                    'id' => $this->room->id,
                    'number' => $this->room->number,
                ];
            }),
            'status' => $this->status,
            'priority' => $this->priority,
            'notes' => $this->notes,
            'assigned_to' => $this->whenLoaded('assignedTo', function () {
                return [
                    'id' => $this->assignedTo->id,
                    'name' => $this->assignedTo->name,
                ];
            }),
            'created_at' => $this->created_at,
        ];
    }
}

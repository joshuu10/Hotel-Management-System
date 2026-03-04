<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaintenanceTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'room' => $this->whenLoaded('room', function () {
                return [
                    'id' => $this->room->id,
                    'number' => $this->room->number,
                ];
            }),
            'assigned_to' => $this->whenLoaded('assignedTo', function () {
                return $this->assignedTo ? [
                    'id' => $this->assignedTo->id,
                    'name' => $this->assignedTo->name,
                ] : null;
            }),
            'actual_cost' => $this->actual_cost,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at,
        ];
    }
}

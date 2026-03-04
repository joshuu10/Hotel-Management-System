<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FolioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'folio_number' => $this->folio_number,
            'total_charges' => $this->total_charges,
            'total_payments' => $this->total_payments,
            'balance' => $this->balance,
            'status' => $this->status,
            'items' => FolioItemResource::collection($this->whenLoaded('items')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
        ];
    }
}

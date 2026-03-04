<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaxFeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'rate' => $this->rate,
            'fixed_amount' => $this->fixed_amount,
            'is_percentage' => $this->is_percentage,
            'is_inclusive' => $this->is_inclusive,
            'is_active' => $this->is_active,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SparePartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'vehicle_id'    => $this->vehicle_id,
            'name'          => $this->name,
            'price'         => (float) $this->price,
            'purchase_date' => $this->purchase_date,
            'quantity'      => $this->quantity,
            'notes'         => $this->notes,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
        ];
    }
}

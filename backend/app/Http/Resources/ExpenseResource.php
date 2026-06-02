<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'vehicle_id'  => $this->vehicle_id,
            'type'        => $this->type,
            'description' => $this->description,
            'amount'      => (float) $this->amount,
            'mileage'     => $this->mileage,
            'date'        => $this->date,
            'notes'       => $this->notes,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}

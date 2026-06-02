<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSparePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => 'sometimes|string|max:255',
            'price'         => 'sometimes|numeric|min:0',
            'purchase_date' => 'sometimes|date',
            'quantity'      => 'nullable|integer|min:1',
            'notes'         => 'nullable|string',
        ];
    }
}

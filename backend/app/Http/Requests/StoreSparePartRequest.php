<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSparePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'quantity'      => 'nullable|integer|min:1',
            'notes'         => 'nullable|string',
        ];
    }
}

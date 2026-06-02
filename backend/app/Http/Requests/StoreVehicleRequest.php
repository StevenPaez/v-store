<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'year'          => 'required|integer|min:1900|max:2100',
            'color'         => 'required|string|max:255',
            'license_plate' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vehicles')->withoutTrashed(),
            ],
        ];
    }
}

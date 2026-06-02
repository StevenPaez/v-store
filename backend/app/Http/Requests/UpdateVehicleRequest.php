<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand'         => 'sometimes|string|max:255',
            'model'         => 'sometimes|string|max:255',
            'year'          => 'sometimes|integer|min:1900|max:2100',
            'color'         => 'sometimes|string|max:255',
            'license_plate' => [
                'sometimes',
                'string',
                'max:20',
                Rule::unique('vehicles')
                    ->ignore($this->route('vehicle')->id)
                    ->withoutTrashed(),
            ],
        ];
    }
}

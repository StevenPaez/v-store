<?php

namespace App\Http\Requests;

use App\Enums\ExpenseType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'        => ['sometimes', 'string', Rule::enum(ExpenseType::class)],
            'description' => 'nullable|string|max:255',
            'amount'      => 'sometimes|numeric|min:0',
            'mileage'     => 'nullable|integer|min:0',
            'date'        => 'sometimes|date',
            'notes'       => 'nullable|string',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Enums\ExpenseType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'        => ['required', 'string', Rule::enum(ExpenseType::class)],
            'description' => 'nullable|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'mileage'     => 'nullable|integer|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string',
        ];
    }
}

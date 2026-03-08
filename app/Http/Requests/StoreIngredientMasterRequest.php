<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIngredientMasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:protein,vegetable,seasoning',
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'The type must be one of: protein, vegetable, or seasoning.',
        ];
    }
}

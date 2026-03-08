<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'                          => 'required|string|max:255',
            'description'                    => 'nullable|string',
            'ingredients'                    => 'required|array|min:1',
            'ingredients.*.ingredient_master_id' => 'required|exists:ingredient_masters,id',
            'ingredients.*.quantity'          => 'required|numeric|min:0.01',
            'ingredients.*.unit_master_id'   => 'required|exists:unit_masters,id',
            'steps'                          => 'required|array|min:1',
            'steps.*.instruction'            => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'ingredients.required'                        => 'At least one ingredient is required.',
            'ingredients.*.ingredient_master_id.required'  => 'Please select an ingredient.',
            'ingredients.*.ingredient_master_id.exists'    => 'The selected ingredient is invalid.',
            'ingredients.*.quantity.required'              => 'Please enter a quantity.',
            'ingredients.*.quantity.min'                   => 'Quantity must be at least 0.01.',
            'ingredients.*.unit_master_id.required'        => 'Please select a unit.',
            'ingredients.*.unit_master_id.exists'          => 'The selected unit is invalid.',
            'steps.required'                              => 'At least one cooking step is required.',
            'steps.*.instruction.required'                => 'Step instruction cannot be empty.',
        ];
    }
}

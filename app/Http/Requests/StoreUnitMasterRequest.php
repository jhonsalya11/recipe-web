<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitMasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:unit_masters,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This unit name already exists.',
        ];
    }
}

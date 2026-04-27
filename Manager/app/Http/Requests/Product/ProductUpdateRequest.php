<?php

namespace App\Http\Requests\Product;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'SKU' => 'required|string|unique:products,SKU',
        'name' => 'required|string|max:150',
        'description' => 'nullable|string',
        'cost_price' => 'required|numeric',
        'quantity' => 'required|integer|min:0'
             //
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The product name is required.',
            'cost_price.required' => 'The cost price is required.',
            'cost_price.numeric' => 'The cost price must be a number.',
            'cost_price.min' => 'The cost price must be at least 0.',
            'SKU.required' => 'The SKU is required.',
            'SKU.unique' => 'The SKU must be unique.',
            'SKU.min' => 'The SKU must be at least 0.',
        ];
    }
}

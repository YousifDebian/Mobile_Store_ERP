<?php

namespace App\Http\Requests\Order;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class OrderUpdateRequest extends FormRequest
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

        'order_status' => 'bail|required|string|in:Pending,Shipped,Cancelled|max:30',
        'order_date'   => 'required|date',

        'inventory_id' => 'sometimes|exists:users,user_id',
        ];
    }

    public function messages(): array
    {
        return [
            'order_status.required' => 'Order status is required.',
            'order_status.string' => 'Order status must be a string.',
            'order_status.in' => 'Order status must be one of: Pending, Shipped, Cancelled.',
            'total_price.required' => 'Total price is required.',
            'total_price.numeric' => 'Total price must be a number.',
            'total_price.min' => 'Total price cannot be negative.',
            'total_amount.required' => 'Total amount is required.',
            'total_amount.string' => 'Total amount must be a string.',
            'total_amount.max' => 'Total amount cannot exceed 30 characters.',
            'order_date.required' => 'Order date is required.',
            'order_date.date' => 'Order date must be a valid date.',
            'inventory_id.required' => 'Inventory ID is required.',
            'inventory_id.exists' => 'Inventory ID does not exist in the database.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'sometimes|in:pending,confirmed,cancelled',
            'items' => 'sometimes|array|min:1',
            'items.*.product_name' => 'required_with:items|string|max:255',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.price' => 'required_with:items|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Status must be pending, confirmed, or cancelled',
            'items.*.product_name.required_with' => 'Each item must have a product name',
            'items.*.quantity.required_with' => 'Each item must have a quantity',
            'items.*.price.required_with' => 'Each item must have a price',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
     public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Order must have at least one item',
            'items.*.product_name.required' => 'Each item must have a product name',
            'items.*.quantity.required' => 'Each item must have a quantity',
            'items.*.price.required' => 'Each item must have a price',
        ];
    }
}

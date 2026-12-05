<?php

namespace App\Http\Requests;

class StoreProductRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|min:2',
            'description'    => 'nullable|string|min:5',
            'price'          => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'images'         => 'required|array|min:1',
            'images.*'       => 'image|mimes:jpg,jpeg,png|max:4048',
        ];
    }
}

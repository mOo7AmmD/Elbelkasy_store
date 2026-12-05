<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{

    public function rules(): array
    {
            return [
            'category_id'    => 'sometimes|exists:categories,id',
            'name'           => 'sometimes|string|min:2',
            'description'    => 'sometimes|nullable|string|min:5',
            'price'          => 'sometimes|numeric|min:0',
            'discount_price' => 'sometimes|nullable|numeric|min:0',
            'stock'          => 'sometimes|integer|min:0',
            'images'         => 'sometimes|array',
            'images.*'       => 'image|mimes:jpg,jpeg,png|max:4048',
        ];
    }
}

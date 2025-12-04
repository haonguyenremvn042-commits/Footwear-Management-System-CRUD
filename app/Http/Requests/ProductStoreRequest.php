<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name'  => 'required|string|max:255',
            'sku'           => 'required|string|max:50',
            'category_id'   => 'required|integer',
            'brand_id'      => 'nullable|integer',
            'stock'         => 'required|integer|min:0',
            'price'         => 'required|numeric|min:0',
            'import_price'  => 'required|numeric|min:0',
            'color'         => 'nullable|string|max:50',
            'size'          => 'nullable|string|max:50',
            'image'         => 'nullable|string|max:255',
            'description'   => 'nullable|string|max:500',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Always returns true, allowing the request to pass authorization.
     * Actual access control can be handled through middleware or policies.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request for creating a product.
     *
     * This ensures all essential product fields are provided and meet the
     * required format, including images, category, pricing, and stock.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            // Product name is required and must not exceed 255 characters.
            'product_name'  => 'required|string|max:255',

            // SKU is required, unique, and limited to 50 characters.
            'sku'           => 'required|string|max:50|unique:products,sku',

            // Category is required and must be a valid integer ID.
            'category_id'   => 'required|integer',

            // Brand ID is optional but must be an integer if provided.
            'brand_id'      => 'nullable|integer',

            // Stock is required, must be an integer, and cannot be negative.
            'stock'         => 'required|integer|min:0',

            // Price is required, must be numeric, and must be zero or above.
            'price'         => 'required|numeric|min:0',

            // Import price is required and must be numeric and non-negative.
            'import_price'  => 'required|numeric|min:0',

            // Color is optional, must be a string, and limited to 50 characters.
            'color'         => 'nullable|string|max:50',

            // Sizes must be an array of integer size IDs if provided.
            'sizes'         => 'nullable|array',
            'sizes.*'       => 'integer',

            // Image is required and must be an array of uploaded files.
            'image'         => 'required|array',

            // Each image must be a valid file type and under 4MB.
            'image.*'       => 'image|mimes:jpg,jpeg,png,webp|max:4096',

            // Description is optional but must not exceed 500 characters.
            'description'   => 'nullable|string|max:500',
        ];
    }
}

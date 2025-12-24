<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Returning true here allows the request to proceed, while actual
     * authorization logic is handled separately in middleware.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled in middleware
    }

    /**
     * Get the validation rules that apply to the product update request.
     *
     * This ensures all required fields are validated properly, and
     * only valid category/brand relationships and images are processed.
     *
     * @return array
     */
    public function rules(): array
    {
        $productId = $this->route('product');

        return [
            // Product name must be provided and cannot exceed 255 characters.
            'product_name' => 'required|string|max:255',

            // Description is optional and must be a string if provided.
            'description'  => 'nullable|string',

            // Price is required, must be numeric, and cannot be negative.
            'price'        => 'required|numeric|min:0',

            // Stock quantity is required, must be an integer, and must be zero or above.
            'stock'        => 'required|integer|min:0',

            // Category must exist in the product_categories table.
            'category_id'  => 'required|integer|exists:product_categories,category_id',

            // Brand must exist in the brands table.
            'brand_id'     => 'required|integer|exists:brands,brand_id',

            // Sizes must be an array, and each selected size must exist in the sizes table.
            'sizes'   => 'nullable|array',
            'sizes.*' => 'exists:sizes,size_id',

            // Images must be an array of uploaded files. Each file must be a valid image type under 2MB.
            'image'      => 'nullable|array',
            'image.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Images selected for removal must be valid image IDs existing in product_images table.
            'remove_images'   => 'nullable|array',
            'remove_images.*' => 'integer|exists:product_images,image_id',
        ];
    }
}

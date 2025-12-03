<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|exists:product_categories,category_id',
            'brand_id' => 'nullable|exists:brands,brand_id',
            'price' => 'required|numeric|min:0',
            'import_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'description' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'product_name.required' => 'Tên sản phẩm không được để trống.',
            'sku.required' => 'SKU là bắt buộc.',
            'sku.unique' => 'SKU đã tồn tại.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'price.required' => 'Giá bán là bắt buộc.',
            'price.min' => 'Giá bán không thể âm.',
            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.max' => 'Ảnh không được vượt quá 5MB.',
        ];
    }
}

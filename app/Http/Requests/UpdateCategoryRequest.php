<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for updating a product category.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $categoryId = $this->route('category');

        return [
            'category_name' => [
                'required',
                'string',
                'max:45',
                Rule::unique('product_categories', 'category_name')->ignore($categoryId, 'category_id'),
            ],
            'description'   => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_name.required' => 'The category name is required.',
            'category_name.string'   => 'The category name must be a string.',
            'category_name.max'      => 'The category name may not exceed 45 characters.',
            'category_name.unique'   => 'The category name has already been taken.',
            'description.string'     => 'The description must be a string.',
            'description.max'        => 'The description may not exceed 255 characters.',
        ];
    }
}

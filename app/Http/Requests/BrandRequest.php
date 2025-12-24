<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     *
     * Always returns true, meaning any authenticated user can proceed.
     * Authorization should be handled via middleware or policies instead.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for creating or updating a brand.
     *
     * - brand_name: required for all operations.
     * - On create: must be unique in the brands table.
     * - On update: unique except for the current updating record.
     * - description: optional field.
     *
     * @return array
     */
    public function rules(): array
    {
        // Determine the brand ID if this is an update request
        $brandId = $this->route('id') ?? $this->route('brand');

        return [
            'brand_name' => [
                'required',
                'string',
                'max:255',
                // Unique rule that ignores the current record during update
                Rule::unique('brands', 'brand_name')->ignore($brandId, 'brand_id'),
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Custom validation messages for BrandRequest.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'brand_name.required' => 'The brand name is required.',
            'brand_name.unique'   => 'This brand name already exists.',
            'brand_name.max'      => 'The brand name may not exceed 255 characters.',
        ];
    }
}

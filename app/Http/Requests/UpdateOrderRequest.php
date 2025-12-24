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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name'     => 'required|string|max:100',
            'customer_phone'    => 'nullable|string|max:20',
            'customer_address'  => 'nullable|string|max:255',
            'status'            => 'required|in:pending,paid,shipping,completed,cancelled',
            'payment_method'    => 'required|in:cod,bank,momo,credit',
            'discount_id'       => 'nullable|exists:discounts,discount_id',
            'products'          => 'required|array|min:1',
            'products.*.variant_id' => 'required|exists:products,product_id',
            'products.*.size_id'    => 'nullable|exists:sizes,size_id',
            'products.*.quantity'   => 'required|integer|min:1',
            'products.*.price'      => 'required|numeric|min:0',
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
            'customer_name.required'        => 'The customer name is required.',
            'customer_name.string'          => 'The customer name must be a string.',
            'customer_name.max'             => 'The customer name may not exceed 100 characters.',
            'customer_phone.string'         => 'The phone must be a string.',
            'customer_phone.max'            => 'The phone may not exceed 20 characters.',
            'customer_address.string'       => 'The address must be a string.',
            'customer_address.max'          => 'The address may not exceed 255 characters.',
            'status.required'               => 'The order status is required.',
            'status.in'                     => 'The selected status is invalid.',
            'payment_method.required'       => 'The payment method is required.',
            'payment_method.in'             => 'The selected payment method is invalid.',
            'discount_id.exists'            => 'The selected discount code is invalid.',
            'products.required'             => 'Please add at least one product to the order.',
            'products.array'                => 'Products must be provided as an array.',
            'products.min'                  => 'Please add at least one product to the order.',
            'products.*.variant_id.required' => 'Each product must have a variant ID.',
            'products.*.variant_id.exists'   => 'One or more selected products do not exist.',
            'products.*.quantity.required'   => 'Each product must have a quantity.',
            'products.*.quantity.integer'    => 'Product quantity must be a whole number.',
            'products.*.quantity.min'        => 'Product quantity must be at least 1.',
            'products.*.price.required'      => 'Each product must have a price.',
            'products.*.price.numeric'       => 'Product price must be a number.',
            'products.*.price.min'           => 'Product price must be 0 or greater.',
        ];
    }
}

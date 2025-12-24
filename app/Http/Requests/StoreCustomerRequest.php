<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool  Always returns true, allowing the request to proceed.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request for creating
     * a new customer record.
     *
     * @return array  A set of validation rules ensuring all required
     *                customer fields are provided with proper formats.
     */
    public function rules(): array
    {
        return [
            // Customer name is required and must be a string up to 255 characters.
            'customer_name' => 'required|string|max:255',

            // Email is required, must follow a valid email format, and be max 255 characters.
            'email'        => 'required|email|max:255',

            // Phone is required and must be a string up to 20 characters.
            'phone'        => 'required|string|max:20',

            // Gender is required and must match one of the allowed values.
            'gender'       => 'required|in:male,female,other',

            // Address is optional but must be a string up to 255 characters if provided.
            'address'      => 'nullable|string|max:255',
        ];
    }
}

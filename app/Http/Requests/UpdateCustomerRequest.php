<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool  Always returns true, allowing all authenticated users
     *               to perform the update request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the update request.
     *
     * Each field uses "sometimes" to make it optional during update.
     * Validation will only apply if the field exists in the request.
     *
     * @return array  List of validation constraints for customer data.
     */
    public function rules(): array
    {
        return [
            // Customer name must be a string with a maximum length of 255 characters.
            'customer_name' => 'sometimes|string|max:255',

            // Email must be a valid email format with a maximum length of 255 characters.
            'email' => 'sometimes|email|max:255',

            // Phone must be a string with a maximum length of 20 characters.
            'phone' => 'sometimes|string|max:20',

            // Gender must be one of the predefined values.
            'gender' => 'sometimes|in:male,female,other',

            // Address is optional and must be a string with a max length of 255 characters.
            'address' => 'sometimes|nullable|string|max:255',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user');

        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', "unique:users,email,{$userId}"],
            'role'  => ['required', 'string', 'in:admin,staff,customer'],
            // Password is optional on update; if provided, it must be confirmed.
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'password_confirmation' => ['nullable', 'string', 'min:6'],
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
            'name.required'  => 'The name is required.',
            'name.string'    => 'The name must be a string.',
            'name.max'       => 'The name may not exceed 255 characters.',
            'email.required' => 'The email is required.',
            'email.email'    => 'The email must be a valid email address.',
            'email.unique'   => 'This email already exists.',
            'role.required'  => 'The role is required.',
            'role.in'        => 'The selected role is invalid.',
        ];
    }
}

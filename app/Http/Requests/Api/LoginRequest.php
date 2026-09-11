<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobile' => 'required|numeric|digits_between:10,15',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.required' => 'Mobile number is required.',
            'mobile.numeric' => 'Enter a valid mobile number.',
            'mobile.digits_between' => 'Enter a valid mobile number.',
        ];
    }
}

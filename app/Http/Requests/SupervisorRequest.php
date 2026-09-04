<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupervisorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $supervisor = $this->route('supervisor');

        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:225',
                Rule::unique('users', 'email')->ignore($supervisor),
            ],
            'mobile' => [
                'required',
                'numeric',
                'digits_between:10,15',
                Rule::unique('users', 'mobile')->ignore($supervisor),
            ],
            'address' => 'nullable|string|max:255',
            'gender' => 'required|in:Male,Female,Others',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'required|boolean',
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        if ($this->isMethod('put') && $this->filled('password')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'The email has already been taken.',
            'mobile.unique' => 'The mobile number has already been taken.',
        ];
    }
}

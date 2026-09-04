<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:225',
            'mobile' => 'nullable|numeric|digits_between:10,15',
            'gstin' => 'nullable|string|max:32',
            'address' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ];
    }
}

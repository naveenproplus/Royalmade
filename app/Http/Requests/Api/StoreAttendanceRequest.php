<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => 'required|integer|exists:projects,id',
            'date' => 'required|date|before_or_equal:today',
            'type' => 'required|in:check_in,check_out',
            'selfie' => 'required|image|mimes:jpeg,jpg,png|max:5120',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Punch type is required.',
            'type.in' => 'Punch type must be check_in or check_out.',
            'selfie.required' => 'A GPS camera selfie is required.',
            'latitude.required' => 'Latitude from the selfie capture is required.',
            'longitude.required' => 'Longitude from the selfie capture is required.',
        ];
    }
}

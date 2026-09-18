<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'client_id' => 'required|exists:clients,id',
            'site_id' => [
                'required',
                Rule::exists('sites', 'id')->where(
                    fn ($query) => $query->where('client_id', $this->input('client_id'))
                ),
            ],
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('projects', 'code')->ignore($project),
            ],
            'capacity_mw' => 'nullable|numeric|min:0',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => ['required', Rule::in(Project::STATUSES)],
            'description' => 'nullable|string|max:2000',
            'supervisor_ids' => 'nullable|array',
            'supervisor_ids.*' => [
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('user_type', 'supervisor')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'Please select a client.',
            'site_id.required' => 'Please select a site.',
            'site_id.exists' => 'Please select a site that belongs to the chosen client.',
        ];
    }
}

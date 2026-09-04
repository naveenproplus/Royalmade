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
            'site_id' => 'required|exists:sites,id',
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('projects', 'code')->ignore($project),
            ],
            'capacity_kw' => 'nullable|numeric|min:0',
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
}

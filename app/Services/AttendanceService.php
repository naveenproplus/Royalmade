<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function markSelfAttendance(User $supervisor, array $payload, UploadedFile $selfie): Attendance
    {
        $project = Project::query()->find($payload['project_id']);

        if (! $project) {
            throw ValidationException::withMessages([
                'project_id' => 'Project not found.',
            ]);
        }

        if (! $supervisor->isAssignedToProject($project->id)) {
            throw ValidationException::withMessages([
                'project_id' => 'You are not assigned to this project.',
            ]);
        }

        if ($project->status !== 'active') {
            throw ValidationException::withMessages([
                'project_id' => 'Attendance can only be marked for active projects.',
            ]);
        }

        $alreadyMarked = Attendance::query()
            ->where('user_id', $supervisor->id)
            ->where('project_id', $project->id)
            ->whereDate('date', $payload['date'])
            ->exists();

        if ($alreadyMarked) {
            throw ValidationException::withMessages([
                'date' => 'Attendance already marked for this project and date.',
            ]);
        }

        $path = $selfie->store('attendances', 'public');

        return Attendance::create([
            'user_id' => $supervisor->id,
            'project_id' => $project->id,
            'date' => $payload['date'],
            'status' => $payload['status'],
            'selfie_path' => $path,
            'latitude' => $payload['latitude'],
            'longitude' => $payload['longitude'],
            'marked_at' => now(),
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

        $this->assertWithinSiteGeofence(
            $project,
            (float) $payload['latitude'],
            (float) $payload['longitude']
        );

        Storage::disk('public')->makeDirectory('attendances');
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

    public function assertWithinSiteGeofence(Project $project, float $latitude, float $longitude): void
    {
        if (Setting::allowsAttendanceAwayFromSite()) {
            return;
        }

        $project->loadMissing('site');
        $site = $project->site;

        if (! $site || $site->latitude === null || $site->longitude === null) {
            throw ValidationException::withMessages([
                'latitude' => 'This site has no allocated location. Ask the office to set site latitude and longitude, or enable away-from-site attendance.',
            ]);
        }

        $distance = self::distanceMeters(
            $latitude,
            $longitude,
            (float) $site->latitude,
            (float) $site->longitude
        );
        $allowed = Setting::attendanceGeofenceMeters();

        if ($distance > $allowed) {
            throw ValidationException::withMessages([
                'latitude' => 'You are '.round($distance).' m away from the allocated site. Attendance must be marked within '.$allowed.' m, or the office must allow punches from other locations.',
            ]);
        }
    }

    public static function distanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 2 * $earth * asin(min(1, sqrt($a)));
    }
}

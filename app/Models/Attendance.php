<?php

namespace App\Models;

use App\Services\AttendanceService;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id',
        'project_id',
        'date',
        'status',
        'selfie_path',
        'latitude',
        'longitude',
        'marked_at',
    ];

    protected $appends = [
        'selfie_url',
        'map_url',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'marked_at' => 'datetime',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getSelfieUrlAttribute(): ?string
    {
        if (! $this->selfie_path) {
            return null;
        }

        $url = generate_file_url($this->selfie_path);

        return $url ?: null;
    }

    public function getMapUrlAttribute(): ?string
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        return 'https://www.google.com/maps?q='.$this->latitude.','.$this->longitude;
    }

    public function distanceFromSiteMeters(): ?float
    {
        $site = $this->project?->site;
        if (
            $this->latitude === null
            || $this->longitude === null
            || ! $site
            || $site->latitude === null
            || $site->longitude === null
        ) {
            return null;
        }

        return AttendanceService::distanceMeters(
            (float) $this->latitude,
            (float) $this->longitude,
            (float) $site->latitude,
            (float) $site->longitude
        );
    }

    public function isAwayFromSite(): bool
    {
        $distance = $this->distanceFromSiteMeters();
        if ($distance === null) {
            return false;
        }

        return $distance > Setting::attendanceGeofenceMeters();
    }
}

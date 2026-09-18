<?php

namespace App\Models;

use App\Services\AttendanceService;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use LogsActivity;

    public const PUNCH_CHECKED_IN = 'checked_in';

    public const PUNCH_COMPLETED = 'completed';

    protected $fillable = [
        'user_id',
        'project_id',
        'date',
        'check_in_at',
        'check_in_selfie_path',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_at',
        'check_out_selfie_path',
        'check_out_latitude',
        'check_out_longitude',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
            'check_in_latitude' => 'float',
            'check_in_longitude' => 'float',
            'check_out_latitude' => 'float',
            'check_out_longitude' => 'float',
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

    public function getPunchStatusAttribute(): string
    {
        return $this->check_out_at ? self::PUNCH_COMPLETED : self::PUNCH_CHECKED_IN;
    }

    public function getPunchStatusLabelAttribute(): string
    {
        return $this->punch_status === self::PUNCH_COMPLETED ? 'Completed' : 'Checked in';
    }

    public function getLastPunchTypeAttribute(): string
    {
        return $this->check_out_at ? 'check_out' : 'check_in';
    }

    public function getCheckInSelfieUrlAttribute(): ?string
    {
        return $this->fileUrl($this->check_in_selfie_path);
    }

    public function getCheckOutSelfieUrlAttribute(): ?string
    {
        return $this->fileUrl($this->check_out_selfie_path);
    }

    public function getCheckInMapUrlAttribute(): ?string
    {
        return $this->mapUrl($this->check_in_latitude, $this->check_in_longitude);
    }

    public function getCheckOutMapUrlAttribute(): ?string
    {
        return $this->mapUrl($this->check_out_latitude, $this->check_out_longitude);
    }

    public function getWorkedMinutesAttribute(): ?int
    {
        if (! $this->check_in_at || ! $this->check_out_at) {
            return null;
        }

        $seconds = $this->check_out_at->getTimestamp() - $this->check_in_at->getTimestamp();

        return max(0, (int) floor($seconds / 60));
    }

    public function getWorkedTimeLabelAttribute(): ?string
    {
        $minutes = $this->worked_minutes;
        if ($minutes === null) {
            return null;
        }

        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        if ($hours > 0 && $mins > 0) {
            return $hours.'h '.$mins.'m';
        }
        if ($hours > 0) {
            return $hours.'h';
        }

        return $mins.'m';
    }

    public function distanceFromSiteMeters(string $punch = 'check_in'): ?float
    {
        $site = $this->project?->site;
        $latitude = $punch === 'check_out' ? $this->check_out_latitude : $this->check_in_latitude;
        $longitude = $punch === 'check_out' ? $this->check_out_longitude : $this->check_in_longitude;

        if (
            $latitude === null
            || $longitude === null
            || ! $site
            || $site->latitude === null
            || $site->longitude === null
        ) {
            return null;
        }

        return AttendanceService::distanceMeters(
            (float) $latitude,
            (float) $longitude,
            (float) $site->latitude,
            (float) $site->longitude
        );
    }

    public function isAwayFromSite(string $punch = 'check_in'): bool
    {
        $distance = $this->distanceFromSiteMeters($punch);
        if ($distance === null) {
            return false;
        }

        return $distance > Setting::attendanceGeofenceMeters();
    }

    private function fileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $url = generate_file_url($path);

        return $url ?: null;
    }

    private function mapUrl(?float $latitude, ?float $longitude): ?string
    {
        if ($latitude === null || $longitude === null) {
            return null;
        }

        return 'https://www.google.com/maps?q='.$latitude.','.$longitude;
    }
}

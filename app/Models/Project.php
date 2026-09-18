<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use SoftDeletes, LogsActivity;

    public const STATUSES = ['draft', 'active', 'on_hold', 'closed'];

    protected $fillable = [
        'site_id',
        'name',
        'code',
        'capacity_mw',
        'budget',
        'start_date',
        'end_date',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'capacity_mw' => 'decimal:2',
            'budget' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function supervisors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_supervisor')->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'active' => 'Active',
            'on_hold' => 'On Hold',
            'closed' => 'Closed',
            default => ucfirst((string) $this->status),
        };
    }

    public static function makeCode(string $siteName, string $projectName, ?int $ignoreId = null): string
    {
        $site = Str::slug($siteName) ?: 'site';
        $project = Str::slug($projectName) ?: 'project';
        $base = Str::limit($site.'-'.$project, 180, '');

        $code = $base;
        $suffix = 2;
        while (static::query()
            ->withTrashed()
            ->where('code', $code)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $code = Str::limit($base, 170, '').'-'.$suffix;
            $suffix++;
        }

        return $code;
    }
}

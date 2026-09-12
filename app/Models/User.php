<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes, LogsActivity;

    protected string $guard_name = 'web';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'user_name',
        'email',
        'mobile',
        'user_type',
        'image',
        'dob',
        'gender',
        'address',
        'state_id',
        'district_id',
        'city_id',
        'pincode_id',
        'role_id',
        'password',
        'password1',
        'is_active',
    ];

    /**
     * User's state
     */
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    /**
     * User's district
     */
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    /**
     * User's city
     */
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    /**
     * User's pincode
     */
    public function pincode()
    {
        return $this->belongsTo(Pincode::class, 'pincode_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $hiddenFromLog = [
        'password',
        'password1',
        'remember_token',
    ];

    protected $appends = [
        'profile_photo',
    ];
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function getRoleNameAttribute()
    {
        return $this->roles->pluck('name')->first();
    }
    public function getProfilePhotoAttribute()
    {
        if ($this->image) {
            $url = generate_file_url($this->image);
            if ($url) {
                return $url;
            }
        }

        return asset('admin_assets/assets/images/logo-sm.png');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_supervisor')->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function isSupervisor(): bool
    {
        return $this->user_type === 'supervisor';
    }

    public function isAssignedToProject(int $projectId): bool
    {
        return $this->projects()->where('projects.id', $projectId)->exists();
    }
}

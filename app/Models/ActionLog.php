<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $fillable = [
        'refer_id',
        'model',
        'action',
        'old_data',
        'new_data',
        'ip',
        'user_id',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];

    public static function logLogin(User $user, bool $remember = false, ?string $guard = 'admin'): void
    {
        static::create([
            'user_id' => $user->id,
            'model' => User::class,
            'refer_id' => $user->id,
            'action' => 'login',
            'new_data' => [
                'guard' => $guard,
                'email' => $user->email,
                'remember' => $remember,
                'user_agent' => request()->userAgent(),
            ],
            'ip' => request()->ip(),
        ]);
    }
}

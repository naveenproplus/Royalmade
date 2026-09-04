<?php

namespace App\Traits;

use App\Models\ActionLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Boot the trait and register model events
     */
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            static::logModelAction($model, 'created', null, $model->toArray());
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            $ignoredFields = static::getIgnoredLogFields($model);

            if (empty(array_diff_key($changes, array_flip($ignoredFields)))) {
                return;
            }

            static::logModelAction($model, 'updated', $model->getOriginal(), $changes);
        });

        static::deleted(function ($model) {
            static::logModelAction($model, 'deleted', $model->toArray(), null);
        });

        if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses(static::class))) {
            static::restored(function ($model) {
                static::logModelAction($model, 'restored', null, $model->toArray());
            });
        }
    }

    /**
     * Fields that should not trigger an activity log when changed alone.
     */
    protected static function getIgnoredLogFields($model): array
    {
        return array_merge(
            ['updated_at'],
            $model->hiddenFromLog ?? ['password', 'password1', 'remember_token']
        );
    }

    /**
     * Log the model action
     */
    protected static function logModelAction($model, string $action, ?array $oldData, ?array $newData): void
    {
        // Get sensitive fields to exclude from logging
        $sensitiveFields = $model->hiddenFromLog ?? ['password', 'password1', 'remember_token'];
        
        if ($oldData) {
            $oldData = array_diff_key($oldData, array_flip($sensitiveFields));
        }
        
        if ($newData) {
            $newData = array_diff_key($newData, array_flip($sensitiveFields));
        }

        $actorId = request()?->user()?->id
            ?? Auth::id()
            ?? Auth::guard('sanctum')->id();

        if (! $actorId) {
            return;
        }

        ActionLog::create([
            'user_id' => $actorId,
            'model' => get_class($model),
            'refer_id' => $model->id ?? null,
            'action' => $action,
            'old_data' => $oldData ? json_decode(json_encode($oldData), true) : null,
            'new_data' => $newData ? json_decode(json_encode($newData), true) : null,
            'ip' => request()->ip(),
            'log_time' => now(),
        ]);
    }
}

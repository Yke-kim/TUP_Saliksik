<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\{
    Auth,
    Request
};

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            self::logChange($model, 'created', null, $model->getAttributes());
        });

        static::updated(function ($model) {
            if (isset($model->stop_audit) && $model->stop_audit === true) {
                return;
            }
            
            $newValues = $model->getChanges();
            
            $oldValues = [];
            foreach ($newValues as $key => $value) {
                $oldValues[$key] = $model->getOriginal($key);
            }

            if (count($newValues) === 1 && isset($newValues['updated_at'])) {
                return;
            }

            self::logChange($model, 'updated', $oldValues, $newValues);
        });

        static::deleted(function ($model) {
            self::logChange($model, 'deleted', $model->getAttributes(), null);
        });
    }

    protected static function logChange($model, $event, $oldValues, $newValues)
    {
        AuditLog::create([
            'user_id'        => Auth::id() ?? null,
            'event'          => $event,
            'auditable_type' => get_class($model),
            'auditable_id'   => $model->id,
            'old_values'     => !empty($oldValues) ? json_encode($oldValues) : null,
            'new_values'     => !empty($newValues) ? json_encode($newValues) : null,
            'user_agent'     => Request::header('User-Agent'),
        ]);
    }
}
<?php

namespace App\Traits;

use App\Models\AuditLog;

trait LogsActivity
{
    /**
     * Boot the trait.
     */
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            AuditLog::log('created', $model, [], $model->getAttributes());
        });

        static::updated(function ($model) {
            $oldValues = [];
            $newValues = [];
            
            foreach ($model->getDirty() as $key => $value) {
                $oldValues[$key] = $model->getOriginal($key);
                $newValues[$key] = $value;
            }

            if (!empty($newValues)) {
                AuditLog::log('updated', $model, $oldValues, $newValues);
            }
        });

        static::deleted(function ($model) {
            AuditLog::log('deleted', $model, $model->getAttributes(), []);
        });
    }
}

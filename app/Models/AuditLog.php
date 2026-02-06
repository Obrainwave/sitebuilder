<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'website_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function model(): MorphTo
    {
        return $this->morphTo('model', 'model_type', 'model_id');
    }

    /**
     * Log an action.
     */
    public static function log(string $action, $model, array $oldValues = [], array $newValues = [])
    {
        try {
            // Don't log sensitive fields
            $sensitiveFields = ['password', 'remember_token', 'api_token'];
            $oldValues = array_diff_key($oldValues, array_flip($sensitiveFields));
            $newValues = array_diff_key($newValues, array_flip($sensitiveFields));

            return self::create([
                'user_id' => auth()->id(),
                'website_id' => $model->website_id ?? null,
                'action' => $action,
                'model_type' => get_class($model),
                'model_id' => $model->id ?? null,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Log error but don't break the application
            \Log::error('Failed to create audit log: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Log a custom action (for non-model events).
     */
    public static function logCustom(string $action, string $description, ?int $websiteId = null, array $metadata = [])
    {
        try {
            return self::create([
                'user_id' => auth()->id(),
                'website_id' => $websiteId,
                'action' => $action,
                'model_type' => 'Custom',
                'model_id' => null,
                'old_values' => [],
                'new_values' => array_merge(['description' => $description], $metadata),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to create custom audit log: ' . $e->getMessage());
            return null;
        }
    }
}

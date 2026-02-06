<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Form extends Model
{
    use LogsActivity;
    protected $fillable = [
        'website_id',
        'name',
        'slug',
        'fields',
        'success_message',
        'send_email_notification',
        'notification_email',
        'store_in_database',
        'spam_protection',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fields' => 'array',
            'send_email_notification' => 'boolean',
            'store_in_database' => 'boolean',
            'spam_protection' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class);
    }

    /**
     * Generate a unique slug for the form
     */
    public static function generateSlug(string $name, int $websiteId): string
    {
        $baseSlug = \Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (self::where('slug', $slug)->where('website_id', $websiteId)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

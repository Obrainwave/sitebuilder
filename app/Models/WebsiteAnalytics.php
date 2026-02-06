<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteAnalytics extends Model
{
    protected $fillable = [
        'website_id',
        'theme_page_id',
        'page_slug',
        'ip_address',
        'user_agent',
        'referrer',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'session_id',
        'is_unique_visitor',
    ];

    protected function casts(): array
    {
        return [
            'is_unique_visitor' => 'boolean',
        ];
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function themePage(): BelongsTo
    {
        return $this->belongsTo(ThemePage::class);
    }
}

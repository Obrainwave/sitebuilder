<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $table = 'website_settings';

    protected $fillable = [
        'website_id',
        'homepage_slug',
        'language',
        'timezone',
        'maintenance_mode',
        'maintenance_password',
        'ip_whitelist',
        'general_settings',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_mode' => 'boolean',
            'ip_whitelist' => 'array',
            'general_settings' => 'array',
        ];
    }

    /**
     * Get the website that owns the settings.
     */
    public function website()
    {
        return $this->belongsTo(Website::class);
    }
}

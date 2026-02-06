<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'subdomain',
        'theme_id',
        'user_id',
        'expiry_date',
        'is_active',
        'is_expired',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'is_active' => 'boolean',
            'is_expired' => 'boolean',
        ];
    }

    /**
     * Get the user that owns the website.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the theme for the website.
     */
    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    /**
     * Check if website is expired.
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date->isPast();
    }

    /**
     * Get the page content for the website.
     */
    public function pageContent()
    {
        return $this->hasMany(PageContent::class);
    }

    /**
     * Get the SEO metadata for the website.
     */
    public function seoMetadata()
    {
        return $this->hasMany(SeoMetadata::class);
    }

    /**
     * Get the website settings.
     */
    public function settings()
    {
        return $this->hasOne(WebsiteSetting::class);
    }

    /**
     * Get the forms for the website.
     */
    public function forms()
    {
        return $this->hasMany(Form::class);
    }

    /**
     * Get the analytics for the website.
     */
    public function analytics()
    {
        return $this->hasMany(WebsiteAnalytics::class);
    }
}

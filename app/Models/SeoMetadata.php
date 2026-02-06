<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoMetadata extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'seo_metadata';

    protected $fillable = [
        'website_id',
        'theme_page_id',
        'meta_title',
        'meta_description',
        'keywords',
        'canonical_url',
        'og_image',
        'indexable',
    ];

    protected function casts(): array
    {
        return [
            'indexable' => 'boolean',
        ];
    }

    /**
     * Get the website that owns the SEO metadata.
     */
    public function website()
    {
        return $this->belongsTo(Website::class);
    }

    /**
     * Get the theme page.
     */
    public function themePage()
    {
        return $this->belongsTo(ThemePage::class);
    }
}

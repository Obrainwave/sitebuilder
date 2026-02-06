<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'page_content';

    protected $fillable = [
        'website_id',
        'theme_page_id',
        'banner_image',
        'banner_text',
        'content_blocks',
        'sections',
        'block_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'content_blocks' => 'array',
            'sections' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Get the website that owns the page content.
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

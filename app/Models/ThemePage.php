<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemePage extends Model
{
    use HasFactory;

    protected $fillable = [
        'theme_id',
        'slug',
        'title',
        'menu_visible',
        'default_order',
        'page_type',
    ];

    protected function casts(): array
    {
        return [
            'menu_visible' => 'boolean',
        ];
    }

    /**
     * Get the theme that owns the page.
     */
    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }
}

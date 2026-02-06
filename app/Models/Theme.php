<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'slug',
        'category_slug',
        'description',
        'preview_image',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user who created the theme.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the theme pages.
     */
    public function pages()
    {
        return $this->hasMany(ThemePage::class);
    }

    /**
     * Get the websites using this theme.
     */
    public function websites()
    {
        return $this->hasMany(Website::class);
    }
}

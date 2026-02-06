<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormSubmission extends Model
{
    protected $fillable = [
        'form_id',
        'website_id',
        'page_id',
        'step',
        'submission_reference',
        'data',
        'ip_address',
        'user_agent',
        'is_spam',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_spam' => 'boolean',
        ];
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(ThemePage::class, 'page_id');
    }
}

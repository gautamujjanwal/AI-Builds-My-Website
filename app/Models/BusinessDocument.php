<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessDocument extends Model
{
    protected $fillable = [
        'business_id',
        'original_name',
        'file_path',
        'file_type',
        'extracted_text',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
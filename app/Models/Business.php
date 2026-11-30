<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'business_name',
        'slug',
        'city',
        'industry',
        'description',
        'email',
        'phone',
        'address',
        'social_links',
        'source_data',
        'website_content',
        'is_published',
        'published_slug',
        'generation_source',
        'website_url',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'source_data' => 'array',
            'website_content' => 'array',
        ];
    }

    public function documents()
{
    return $this->hasMany(BusinessDocument::class);
}
}

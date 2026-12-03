<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'number_label',
        'slug',
        'title',
        'subtitle',
        'tagline',
        'icon',
        'short_description',
        'description',
        'features',
        'image',
        'primary_cta_text',
        'primary_cta_route',
        'theme_variant',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
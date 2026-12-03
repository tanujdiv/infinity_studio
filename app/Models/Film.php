<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category_tag',
        'sub_label',
        'youtube_id',
        'thumbnail',
        'description',
        'sort_order',
        'is_premiere',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_premiere' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'technologies',
        'project_type',
        'symbol',
        'theme',
        'image_path',
        'github_url',
        'live_url',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}

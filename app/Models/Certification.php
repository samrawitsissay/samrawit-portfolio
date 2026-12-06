<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $fillable = [
        'title',
        'issuer',
        'category',
        'issue_date',
        'description',
        'credential_id',
        'credential_url',
        'image',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
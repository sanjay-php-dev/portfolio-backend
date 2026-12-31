<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'project_url',
        'technologies',
        'image',
    ];

    protected $casts = [
        'technologies' => 'array',
    ];
}

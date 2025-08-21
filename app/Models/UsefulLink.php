<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class UsefulLink extends Model
{
    protected $fillable = [
        'name',
        'link',
    ];

    protected $casts = [
        'link' => 'string',
    ];
}

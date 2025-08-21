<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Publication extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'custom_fields',
        'status',
    ];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();
    }
}

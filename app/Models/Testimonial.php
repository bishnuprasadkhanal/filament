<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'message',
        'rating',
        'status',
        'submitted_date',
        'custom_fields',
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

<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
        'description',
        'requirements',
        'is_popular',
    ];

    protected $casts = [
        'requirements' => 'array',
    ];

    public function universities()
    {
        return $this->hasMany(University::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();

        $this->addMediaCollection('flag')
            ->singleFile();
    }
}

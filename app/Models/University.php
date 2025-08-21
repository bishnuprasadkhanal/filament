<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class University extends Model
{
    protected $fillable = [
        'name',
        'location',
        'description',
        'website',
        'country_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();
    }
}

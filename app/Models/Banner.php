<?php

namespace App\Models;

use App\Models\BaseModel as Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Banner extends Model
{
    protected $fillable = ['name', 'description', 'type', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('banner_images')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
        // ->registerMediaConversions(function (Media $media) {
        //     $this->addMediaConversion('optimized')
        //         ->width(1920)
        //         ->height(1080)
        //         ->sharpen(10);
        // });
    }
}

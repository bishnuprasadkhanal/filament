<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Models\BaseModel as Model;

class Gallery extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'uuid',
        'slug',
        'description',
        'custom_fields',
        'parent_id',
        'status',
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'status' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
             ->singleFile()
             ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif']);
        $this->addMediaCollection('gallery')
             ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif']);
    }

    public function parent()
    {
        return $this->belongsTo(Gallery::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Gallery::class, 'parent_id');
    }   
}
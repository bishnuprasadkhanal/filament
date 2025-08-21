<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category_id',
        'user_id',
        'client_id',
        'status',
        'custom_fields',
    ];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getcategoryDataAttribute()
    {
        $category = $this->category; 

        if (!$category) {
            return null;  
        }
    
        return [
            'id' => $category->uuid,
            'name' => $category->name,
            'slug' => $category->slug,
            'image' => $category->getFirstMediaUrl('category_images'),
        ];
    }
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // public function registerMediaCollections(): void
    // {
    //     $this->addMediaCollection('images')
    //         ->singleFile();
    //     $this->addMediaCollection('gallery');
    // }
}

<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Blog extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'category_id',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();
    }
}

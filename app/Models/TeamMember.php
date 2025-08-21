<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'position',
        'bio',
        'email',
        'social_links',
        'specialties',
        'experience',
        'hierarchy_order',
    ];

    protected $casts = [
        'social_links' => 'array',
        'specialties' => 'array',
        'hierarchy_order' => 'integer',
    ];  

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();
    }
}

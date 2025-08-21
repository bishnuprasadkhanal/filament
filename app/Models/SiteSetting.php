<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'company_name',
        'email',
        'phone',
        'location',
        'map',
        'social_links',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
        $this->addMediaCollection('favicons')->singleFile();
        $this->addMediaCollection('partner_university_banner')->singleFile();
    }


}

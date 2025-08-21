<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;

class AboutCompany extends BaseModel
{

    protected $fillable = [
        'name',
        'uuid',
        'description',
        'custom_fields',
        'vision',
        'objective',
        'mission',
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'uuid' => 'string',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->singleFile();
        $this->addMediaCollection('about_mission')
            ->singleFile();
    }
}

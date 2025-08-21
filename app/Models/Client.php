<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'website',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }



    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logos')
            ->singleFile();
    }
}

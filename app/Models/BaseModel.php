<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSlugAndUuid;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class BaseModel extends Model implements HasMedia
{
    use HasSlugAndUuid, InteractsWithMedia;

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}

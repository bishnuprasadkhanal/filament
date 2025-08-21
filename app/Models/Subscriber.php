<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Subscriber extends Model
{
    protected $fillable = [
        'email',
        'status',
    ];
}

<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Faq extends Model
{
    protected $fillable = ['question', 'answer', 'status','heirarchy_order'];
}

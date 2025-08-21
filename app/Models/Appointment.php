<?php

namespace App\Models;

use App\Models\BaseModel as Model;

class Appointment extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'service_id', 'preferred_date', 'preferred_time', 'consultation_type', 'message'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}

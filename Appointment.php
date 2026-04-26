<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class Appointment extends Model
{
    protected $fillable = [
        'customer_name',
        'contact',
        'service_id',
        'date',
        'time',
        'price'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // ✅ ADD THIS METHOD
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
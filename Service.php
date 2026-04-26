<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Appointment; // ✅ add this import

class Service extends Model
{
    protected $fillable = [
        'name',
        'price'
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
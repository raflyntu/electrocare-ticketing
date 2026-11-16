<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'service_name',
        'device_type',
        'damage_category',
        'base_price',
        'estimated_duration'
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
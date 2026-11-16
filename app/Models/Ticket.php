<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_code', 'customer_id', 'technician_id', 'service_id',
        'device_type', 'brand_model', 'serial_number',
        'damage_category', 'problem_description',
        'priority', 'status',
        'base_service_price', 'priority_multiplier', 'service_fee',
        'internal_notes', 'customer_notes',
        'parts_list', 'parts_detail', 'parts_cost', 'total_cost',
        'warranty_period', 'warranty_terms',
        'completed_at', 'created_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'parts_list' => 'array',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
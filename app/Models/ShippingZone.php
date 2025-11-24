<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'states',
        'pincodes',
        'base_rate',
        'per_kg_rate',
        'is_active',
    ];

    protected $casts = [
        'states' => 'array',
        'pincodes' => 'array',
        'base_rate' => 'decimal:2',
        'per_kg_rate' => 'decimal:2',
    ];

    public function calculateShipping($weight = 0)
    {
        return $this->base_rate + ($this->per_kg_rate * $weight);
    }
}




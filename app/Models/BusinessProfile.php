<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'company_address',
        'city',
        'state',
        'country',
        'pincode',
        'gst_number',
        'pan_number',
        'business_type',
        'registration_number',
        'verification_status',
        'verification_notes',
        'bank_account_number',
        'bank_ifsc',
        'bank_name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}




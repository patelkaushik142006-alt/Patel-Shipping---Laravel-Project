<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'customer_code',
        'name',
        'company_name',
        'email',
        'phone',
        'alternate_number',
        'address',
        'city',
        'state',
        'pincode',
        'gst_number',
        'registration_date',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
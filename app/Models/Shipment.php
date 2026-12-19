<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Customer;
class Shipment extends Model
{
    protected $fillable = [
        'shipment_no', 'customer_id', 'sender_name', 'sender_mobile',
        'sender_address', 'receiver_name', 'receiver_mobile', 'receiver_address',
        'origin', 'destination', 'goods_description', 'quantity', 'weight',
        'transport_mode', 'shipping_charges', 'payment_status', 'status',
        'shipment_date', 'expected_delivery',
    ];

    protected $casts = [
        'shipment_date' => 'date',
        'expected_delivery' => 'date',
        'weight' => 'decimal:2',
        'shipping_charges' => 'decimal:2',
    ];

   public function customer()
    {
    return $this->belongsTo(Customer::class, 'customer_id');
    }
public function trackingUpdates()
    {
    return $this->hasMany(TrackingUpdate::class)
                ->orderBy('tracking_date', 'asc');
    }
}
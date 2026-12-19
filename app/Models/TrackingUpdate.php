<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingUpdate extends Model
{
    protected $fillable = [
        'shipment_id',
        'status',
        'location',
        'description',
        'updated_by',
        'tracking_date',
    ];

    protected function casts(): array
    {
        return [
            'tracking_date' => 'datetime',
        ];
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantNotification extends Model
{
    protected $fillable = [
        'restaurant_id',
        'reservation_id',
        'type',
        'payload',
        'read_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'read_at' => 'datetime',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}

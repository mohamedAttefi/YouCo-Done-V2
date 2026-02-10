<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilitySlot extends Model
{
    protected $fillable = [
        'restaurant_id',
        'date',
        'start_time',
        'end_time',
        'capacity',
        'remaining_capacity',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHour extends Model
{
    protected $fillable = [
        'restaurant_id',
        'day_of_week',
        'start_time',
        'end_time',
        'is_closed',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}

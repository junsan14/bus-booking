<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
    protected $fillable = [
  'route_id','bus_id','travel_date','departure_time','price_rwf','booked_count'
];

}

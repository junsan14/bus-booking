<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    protected $fillable = [
        'user_id',
        'trip_id',
        'status',
        'code',
        'expires_at',
        'amount_rwf',
    ];
}

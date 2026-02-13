<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    public function company()
    {
        return $this->belongsTo(BusCompany::class, 'bus_company_id');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
    protected $fillable = ['bus_company_id', 'name', 'capacity'];

}

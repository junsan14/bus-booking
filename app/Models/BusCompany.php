<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusCompany extends Model
{
    public function buses()
    {
        return $this->hasMany(Bus::class);
    }

}

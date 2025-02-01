<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $table = "productions";
    protected $guarded = [];

    public function cars()
    {
        return $this->hasMany(Car::class, 'production_id');
    }
}

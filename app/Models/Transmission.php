<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transmission extends Model
{
    protected $table = "transmissions"; // Table name for transmissions
    protected $guarded = [];

    // A transmission has many cars
    public function cars()
    {
        return $this->hasMany(Car::class, 'transmission_id'); // Foreign key: transmission_id
    }
}

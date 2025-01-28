<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $table = "models"; // Table name for car models
    protected $guarded = [];

    // A car model has many cars
    public function cars()
    {
        return $this->hasMany(Car::class, 'model_id'); // Foreign key: model_id
    }
}

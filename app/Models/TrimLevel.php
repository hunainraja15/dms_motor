<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrimLevel extends Model
{
    protected $guarded = [];

    public function model()
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }
    
    public function cars()
    {
        return $this->hasMany(Car::class, 'trim_level_id');
    }
}

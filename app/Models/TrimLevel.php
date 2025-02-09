<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrimLevel extends Model
{
    protected $guarded = [];
    
    public function cars()
    {
        return $this->hasMany(Car::class, 'trim_level_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'trimLevels', 'id');
    }
}

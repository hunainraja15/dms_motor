<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    //
    protected $guarded = [];

    public function dealer()
    {
        return $this->belongsTo(User::class, 'dealers');
    }

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id'); // Ensure car_id exists in purchases table
    }

    public function trimLevel()
    {
        return $this->belongsTo(TrimLevel::class, 'trim_level_id');
    }

    public function production()
    {
        return $this->belongsTo(Production::class, 'interior_color');
    }

    public function interiorColor()
{
    return $this->belongsTo(Production::class, 'interior_color');
}

}

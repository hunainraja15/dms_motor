<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $guarded = []; // This allows all attributes to be mass-assigned

    public function model()
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }

    public function trimLevel()
    {
        return $this->belongsTo(TrimLevel::class, 'trim_level_id');
    }

    public function transmission()
    {
        return $this->belongsTo(Transmission::class, 'transmission_id');
    }

    public function production()
    {
        return $this->belongsTo(Production::class, 'production_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'interior_color', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $table = "productions";
    protected $guarded = [];

     // Relationship with Purchases
     public function purchases()
     {
         return $this->hasMany(Purchase::class, 'interior_color');
     }
 
     // Relationship with Cars
     public function cars()
     {
         return $this->hasMany(Car::class, 'production_id');
     }
}

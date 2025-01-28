<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessory extends Model
{
    protected $guarded = [];
    use HasFactory;

    public function trimLevels()
    {
        return $this->belongsToMany(TrimLevel::class, 'accessory_trim_level');
    }
}

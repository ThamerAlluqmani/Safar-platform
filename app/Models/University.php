<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;
    protected $with = ['clubs' , 'activities'];

    public function activities(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function clubs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Club::class);
    }

}

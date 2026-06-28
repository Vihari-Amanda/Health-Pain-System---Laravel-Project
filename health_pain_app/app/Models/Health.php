<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Health extends Model
{
    protected $fillable = [
        'date',
        'workout',
        'water',
        'meals',
        'sleep',
        'pain_level'
    ];
}
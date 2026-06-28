<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pain extends Model
{
    protected $fillable = [
        'user_id',
        'location',
        'level',
        'notes',
        'date'
    ];
}
<?php

namespace App\Models\employee;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['from' => 'datetime:H:i', 'to' => 'datetime:H:i'];
}

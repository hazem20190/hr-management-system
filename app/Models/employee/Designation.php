<?php

namespace App\Models\employee;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $guarded = ['id'];

    public function department()
    {
        return $this->belongsTo(Department::class, 'designation_id', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'designation_id', 'id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'designation_id', 'id');
    }
}

<?php

namespace App\Models\employee;

use App\Models\EmployeeLifecycle\Transfer;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $guarded = ['id'];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'department_id', 'id');
    }

    public function deignations()
    {
        return $this->hasMany(Designation::class, 'deignation_id', 'id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id', 'id');
    }


    public function toTransfers()
    {
        return $this->hasMany(Transfer::class, 'to_department_id', 'id');
    }

    public function fromTransfers()
    {
        return $this->hasMany(Transfer::class, 'from_department_id', 'id');
    }
}
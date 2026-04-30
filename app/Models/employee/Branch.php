<?php

namespace App\Models\employee;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $guarded = ['id'];
    // protected $table = 'branches';

    public function departments()
    {
        return $this->hasMany(Department::class, 'department_id', 'id');
    }

    public function designations()
    {
        return $this->hasMany(Designation::class, 'designation_id', 'id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'branch_id', 'id');
    }
}

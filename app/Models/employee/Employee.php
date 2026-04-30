<?php

namespace App\Models\employee;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date_of_birth' => 'datetime:Y-m-d', 'date_of_joing' => 'datetime:Y-m-d'];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id', 'id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id', 'id');
    }

    public function employeeAttachments()
    {
        return $this->hasMany(EmployeeAttachment::class, 'employee_id', 'id');
    }
}

<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\employee\Designation;
use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Transfer extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'transfer_date' => 'date:Y-m-d',
        'effective_date' => 'date:Y-m-d'
    ];

    public function transferDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function effectiveDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
    public function toBranch()
    {
        return $this->belongsTo(Branch::class, 'to_branch_id', 'id');
    }

    public function toDepartment()
    {
        return $this->belongsTo(Department::class, 'to_department_id', 'id');
    }

    public function toDesignation()
    {
        return $this->belongsTo(Designation::class, 'to_designation_id', 'id');
    }

    public function fromBranch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id', 'id');
    }

    public function fromDepartment()
    {
        return $this->belongsTo(Department::class, 'from_department_id', 'id');
    }

    public function fromDesignation()
    {
        return $this->belongsTo(Designation::class, 'from_designation_id', 'id');
    }
}
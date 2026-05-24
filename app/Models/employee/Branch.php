<?php

namespace App\Models\employee;

use App\Models\EmployeeLifecycle\Transfer;
use App\Models\organization_structure\Announcement;
use App\Models\organization_structure\Holiday;
use App\Models\recruitment\JobPosting;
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

    public function toTransfers()
    {
        return $this->hasMany(Transfer::class, 'to_branch_id', 'id');
    }

    public function fromTransfers()
    {
        return $this->hasMany(Transfer::class, 'from_branch_id', 'id');
    }


    public function holidays()
    {
        return $this->belongsToMany(Holiday::class, 'branch_holiday')->withTimestamps();
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'branch_id', 'id');
    }

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'branch_id', 'id');
    }
}
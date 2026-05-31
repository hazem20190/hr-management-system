<?php

namespace App\Models\employee;

use App\Models\EmployeeLifecycle\Transfer;
use App\Models\organization_structure\Announcement;
use App\Models\organization_structure\Holiday;
use App\Models\recruitment\JobPosting;
use App\Models\Training\TrainingType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $guarded = ['id'];
    // protected $table = 'branches';

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'department_id', 'id');
    }

    public function designations(): HasMany
    {
        return $this->hasMany(Designation::class, 'designation_id', 'id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'branch_id', 'id');
    }

    public function toTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_branch_id', 'id');
    }

    public function fromTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_branch_id', 'id');
    }


    public function holidays(): BelongsToMany
    {
        return $this->belongsToMany(Holiday::class, 'branch_holiday')->withTimestamps();
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'branch_id', 'id');
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class, 'branch_id', 'id');
    }

    public function trainingTypes(): HasMany
    {
        return $this->hasMany(TrainingType::class, 'branch_id', 'id');
    }
}
<?php

namespace App\Models\employee;

use App\Models\EmployeeLifecycle\Transfer;
use App\Models\organization_structure\Announcement;
use App\Models\recruitment\JobPosting;
use App\Models\Training\TrainingType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $guarded = ['id'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'department_id', 'id');
    }

    public function deignations(): HasMany
    {
        return $this->hasMany(Designation::class, 'deignation_id', 'id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'department_id', 'id');
    }


    public function toTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_department_id', 'id');
    }

    public function fromTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_department_id', 'id');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'department_id', 'id');
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class, 'department_id', 'id');
    }

    public function trainingTypes(): BelongsToMany
    {
        return $this->belongsToMany(TrainingType::class, 'department_training_type');
    }
}
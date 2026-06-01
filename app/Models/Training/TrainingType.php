<?php

namespace App\Models\Training;

use App\Models\employee\Branch;
use App\Models\employee\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingType extends Model
{
    protected $guarded = ['id'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'department_training_type');
    }

    public function trainigPrograms(): HasMany
    {
        return $this->hasMany(TrainingProgram::class, 'training_type_id', 'id');
    }
}
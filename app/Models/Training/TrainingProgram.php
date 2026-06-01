<?php

namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProgram extends Model
{
    protected $guarded = ['id'];


    protected $casts = ['cost' => 'decimal:2'];

    public function trainingType(): BelongsTo
    {
        return $this->belongsTo(TrainingType::class, 'training_type_id', 'id');
    }

    public function trainingAssessments(): HasMany
    {
        return $this->hasMany(TrainingAssessment::class, 'training_program_id', 'id');
    }

    public function trainingSessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class, 'training_program_id', 'id');
    }

    public function employeeTrainings(): HasMany
    {
        return $this->hasMany(EmployeeTraining::class, 'training_program_id', 'id');
    }
}
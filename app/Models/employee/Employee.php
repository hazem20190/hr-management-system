<?php

namespace App\Models\employee;

use App\Models\Asset\AssetAssignment;
use App\Models\attendance\AttendnceRecord;
use App\Models\attendance\Biometric;
use App\Models\attendance\Regularization;
use App\Models\attendance\Timesheet;
use App\Models\EmployeeLifecycle\Award;
use App\Models\EmployeeLifecycle\Complaint;
use App\Models\EmployeeLifecycle\Promotion;
use App\Models\EmployeeLifecycle\Resignation;
use App\Models\EmployeeLifecycle\Termination;
use App\Models\EmployeeLifecycle\Transfer;
use App\Models\EmployeeLifecycle\Trip;
use App\Models\EmployeeLifecycle\Warning;
use App\Models\leave\Application;
use App\Models\leave\Balance;
use App\Models\Payroll\EmployeeSalary;
use App\Models\Payroll\PayrollDetail;
use App\Models\performance\EmployeeReview;
use App\Models\performance\Goal;
use App\Models\recruitment\CandidateOnboarding;
use App\Models\Training\EmployeeTraining;
use App\Models\Training\TrainingSession;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Employee extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date_of_birth' => 'date:Y-m-d', 'date_of_joing' => 'date:Y-m-d', 'salary' => 'decimal:2'];

    public function salary(): Attribute
    {
        return Attribute::make(get: fn($value) => number_format($value, 2));
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class, 'designation_id', 'id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id', 'id');
    }

    public function employeeAttachments(): HasMany
    {
        return $this->hasMany(EmployeeAttachment::class, 'employee_id', 'id');
    }

    public function timesheets(): HasMany
    {
        return $this->hasMany(Timesheet::class, 'employee_id', 'id');
    }

    public function biometrics(): HasMany
    {
        return $this->hasMany(Biometric::class, 'employee_id', 'id');
    }

    public function regularizations(): HasMany
    {
        return $this->hasMany(Regularization::class, 'employee_id', 'id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'employee_id', 'id');
    }

    public function balances(): HasMany
    {
        return $this->hasMany(Balance::class, 'employee_id', 'id');
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class, 'employee_id', 'id');
    }

    public function employeeReviews(): HasMany
    {
        return $this->hasMany(EmployeeReview::class, 'employee_id', 'id');
    }

    public function employeeReviewsGiven(): HasMany
    {
        return $this->hasMany(EmployeeReview::class, 'reviewer_id', 'id');
    }

    public function awards(): HasMany
    {
        return $this->hasMany(Award::class, 'employee_id', 'id');
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class, 'employee_id', 'id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'employee_id', 'id');
    }

    public function warnings(): HasMany
    {
        return $this->hasMany(Warning::class, 'employee_id', 'id');
    }

    public function resignations(): HasMany
    {
        return $this->hasMany(Resignation::class, 'employee_id', 'id');
    }

    public function terminations(): HasMany
    {
        return $this->hasMany(Termination::class, 'employee_id', 'id');
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class, 'employee_id', 'id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Trip::class, 'employee_id', 'id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'complainant_id', 'id');
    }

    public function againsts(): MorphMany
    {
        return $this->morphMany(Complaint::class, 'againstable');
    }

    public function candidateOnboardings(): HasMany
    {
        return $this->hasMany(CandidateOnboarding::class, 'employee_id', 'id');
    }

    public function candidateOnboardingBuddies(): HasMany
    {
        return $this->hasMany(CandidateOnboarding::class, 'buddy_employee_id', 'id');
    }

    public function trainingSessions(): BelongsToMany
    {
        return $this->belongsToMany(TrainingSession::class, 'employee_training_session');
    }

    public function employeeTrainings(): HasMany
    {
        return $this->hasMany(EmployeeTraining::class, 'employee_id', 'id');
    }

    public function employeeSalary(): HasOne
    {
        return $this->hasOne(EmployeeSalary::class, 'employee_id', 'id');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendnceRecord::class, 'employee_id', 'id');
    }

    public function payrollDetails(): HasMany
    {
        return $this->hasMany(PayrollDetail::class, 'employee_id', 'id');
    }

    public function assetAssignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'employee_id', 'id');
    }
}

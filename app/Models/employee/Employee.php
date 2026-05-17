<?php

namespace App\Models\employee;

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
use App\Models\performance\EmployeeReview;
use App\Models\performance\Goal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Employee extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date_of_birth' => 'date:Y-m-d', 'date_of_joing' => 'date:Y-m-d'];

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

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class, 'employee_id', 'id');
    }

    public function biometrics()
    {
        return $this->hasMany(Biometric::class, 'employee_id', 'id');
    }

    public function regularizations()
    {
        return $this->hasMany(Regularization::class, 'employee_id', 'id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'employee_id', 'id');
    }

    public function balances()
    {
        return $this->hasMany(Balance::class, 'employee_id', 'id');
    }

    public function goals()
    {
        return $this->hasMany(Goal::class, 'employee_id', 'id');
    }

    public function employeeReviews()
    {
        return $this->hasMany(EmployeeReview::class, 'employee_id', 'id');
    }

    public function employeeReviewsGiven()
    {
        return $this->hasMany(EmployeeReview::class, 'reviewer_id', 'id');
    }

    public function awards()
    {
        return $this->hasMany(Award::class, 'employee_id', 'id');
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class, 'employee_id', 'id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class, 'employee_id', 'id');
    }

    public function warnings()
    {
        return $this->hasMany(Warning::class, 'employee_id', 'id');
    }

    public function resignations()
    {
        return $this->hasMany(Resignation::class, 'employee_id', 'id');
    }

    public function terminations()
    {
        return $this->hasMany(Termination::class, 'employee_id', 'id');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class, 'employee_id', 'id');
    }

    public function expenses()
    {
        return $this->hasMany(Trip::class, 'employee_id', 'id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'complainant_id', 'id');
    }

    public function againsts(): MorphMany
    {
        return $this->morphMany(Complaint::class, 'againstable');
    }
}

<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Warning extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'warning_date' => 'date:Y-m-d',
        'expiry_date' => 'date:Y-m-d',
        'improvement_start_date' => 'date:Y-m-d',
        'improvement_end_date' => 'date:Y-m-d',
        'acknowledged_date' => 'date:Y-m-d',
        'has_improvement' => 'boolean'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id', 'id');
    }

    public function warningDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function expiryDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function improvementStartDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function improvementEndDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}
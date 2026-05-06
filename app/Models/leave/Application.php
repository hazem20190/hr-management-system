<?php

namespace App\Models\leave;

use App\Models\employee\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
    ];

    public function appliedOn(): Attribute
    {
        return Attribute::make(get: fn () => Carbon::parse($this->created_at)->format('Y-m-d'));
    }

    public function startDate(): Attribute
    {
        return Attribute::make(get: fn ($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function endDate(): Attribute
    {
        return Attribute::make(get: fn ($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id', 'id');
    }
}

<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Resignation extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'resignation_date'      => 'date:Y-m-d',
        'last_working_day'      => 'datetime:Y-m-d',
        'exit_interview_date'   => 'date:Y-m-d',
        'exit_interview'        => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function resignationDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function lastWorkingDay(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function noticePeriod(): Attribute
    {
        return Attribute::make(get: fn() => Carbon::parse($this->resignation_date)
            // ->diffForHumans(Carbon::parse($this->resignation_date), 1, false, 2,)
            ->diffInDays($this->last_working_day) . ' Days');
    }
}

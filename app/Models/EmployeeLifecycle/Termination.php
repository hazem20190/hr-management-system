<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Termination extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'notice_date'       => 'datetime:Y-m-d',
        'termination_date'  => 'datetime:Y-m-d',
        'interview_date'    => 'datetime:Y-m-d',
        'exit_interview'    => 'boolean'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function terminationDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function noticeDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function interviewDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function noticePeriod(): Attribute
    {
        return Attribute::make(get: fn() => Carbon::parse($this->notice_date)
            // ->diffForHumans(Carbon::parse($this->resignation_date), 1, false, 2,)
            ->diffInDays($this->termination_date) . ' Days');
    }
}
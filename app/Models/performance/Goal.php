<?php

namespace App\Models\performance;

use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Goal extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['start_date' => 'date:Y-m-d', 'end_date' => 'date:Y-m-d'];

    public function goalType()
    {
        return $this->belongsTo(GoalType::class, 'goal_type_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function startDate(): Attribute
    {
        return Attribute::make(get: fn ($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function endDate(): Attribute
    {
        return Attribute::make(get: fn ($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}

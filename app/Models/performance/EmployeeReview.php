<?php

namespace App\Models\performance;

use App\Models\employee\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class EmployeeReview extends Model
{

    protected $guarded = ['id'];

    protected $casts = ['review_date' => 'date:Y-m-d', 'completion_date' => 'date:Y-m-d'];

    public function indicators()
    {
        return $this->hasMany(Indicator::class, 'indicator_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id', 'id');
    }

    public function reviewCycle()
    {
        return $this->belongsTo(ReviewCycle::class, 'review_cycle_id', 'id');
    }

    public function reviewDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function completionDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}
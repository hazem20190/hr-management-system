<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Employee;
use App\Models\organization_structure\AwardType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Award extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['award_date' => 'date:Y-m-d'];

    public function awardType()
    {
        return $this->belongsTo(AwardType::class, 'award_type_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function awardDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}
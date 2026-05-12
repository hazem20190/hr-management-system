<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Designation;
use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Promotion extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['promotion_date' => 'date:Y-m-d', 'effective_date' => 'date:Y-m-d'];

    public function promotionDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function effectiveDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function oldDesignation()
    {
        return $this->belongsTo(Designation::class, 'old_designation_id', 'id');
    }

    public function newDesignation()
    {
        return $this->belongsTo(Designation::class, 'new_designation_id', 'id');
    }
}

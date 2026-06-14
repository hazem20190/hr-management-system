<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class PayrollRun extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'pay_date' => 'date:Y-m-d',
    ];

    public function startDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function endDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function payDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function payrollDetails(): HasMany
    {
        return $this->hasMany(PayrollDetail::class, 'payroll_run_id', 'id');
    }
}
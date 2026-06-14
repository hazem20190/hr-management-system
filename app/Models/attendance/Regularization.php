<?php

namespace App\Models\attendance;

use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Regularization extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'clockin' => 'datetime:H:i:s',
        'clockout' => 'datetime:H:i:s',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function attendanceRecord(): HasOne
    {
        return $this->hasOne(AttendnceRecord::class, 'regularization_id', 'id');
    }

    public function clockin(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('H:i'));
    }

    public function clockout(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('H:i'));
    }


    public function workingHours(): Attribute
    {
        return Attribute::make(get: function () {
            if (!$this->clockin || !$this->clockout) {
                return 0;
            }
            $minutes = Carbon::parse($this->clockin)->diffInMinutes(Carbon::parse($this->clockout));
            return round($minutes / 60, 2);
        });
    }
}
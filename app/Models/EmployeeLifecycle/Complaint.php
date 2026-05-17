<?php

namespace App\Models\EmployeeLifecycle;

use App\Models\employee\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Complaint extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'complaint_date' => 'date:Y-m-d',
        'resolution_deadline_date' => 'date:Y-m-d',
        'resolution_date' => 'date:Y-m-d',
        'follow_up_date' => 'date:Y-m-d',
        'anonymous' => 'boolean'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'complainant_id', 'id');
    }

    public function againstable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to_id', 'id');
    }

    public function complaintDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function resolutionDeadlineDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function resolutionDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function followUpDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}
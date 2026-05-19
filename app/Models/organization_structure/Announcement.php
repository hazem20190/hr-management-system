<?php

namespace App\Models\organization_structure;

use App\Models\employee\Branch;
use App\Models\employee\Department;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Announcement extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d'
    ];


    public function startDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function endDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }


    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }
}

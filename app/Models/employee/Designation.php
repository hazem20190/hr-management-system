<?php

namespace App\Models\employee;

use App\Models\EmployeeLifecycle\Promotion;
use App\Models\EmployeeLifecycle\Transfer;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $guarded = ['id'];

    public function department()
    {
        return $this->belongsTo(Department::class, 'designation_id', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'designation_id', 'id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'designation_id', 'id');
    }

    public function oldPromotions()
    {
        return $this->belongsTo(Promotion::class, 'old_designation_id', 'id');
    }

    public function newPromotions()
    {
        return $this->belongsTo(Promotion::class, 'new_designation_id', 'id');
    }


    public function toTransfers()
    {
        return $this->hasMany(Transfer::class, 'to_designation_id', 'id');
    }

    public function fromTransfers()
    {
        return $this->hasMany(Transfer::class, 'from_designation_id', 'id');
    }
}
<?php

namespace App\Models\leave;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $guarded = ['id'];

    public function applications()
    {
        return $this->hasMany(Application::class, 'leave_type_id', 'id');
    }

    public function policies()
    {
        return $this->hasMany(Policy::class, 'leave_type_id', 'id');
    }

    public function balances()
    {
        return $this->hasMany(Balance::class, 'leave_type_id', 'id');
    }
}

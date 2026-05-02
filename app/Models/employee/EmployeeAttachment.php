<?php

namespace App\Models\employee;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttachment extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['expired_date' => 'date:Y-m-d'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}

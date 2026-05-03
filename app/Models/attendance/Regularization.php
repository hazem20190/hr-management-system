<?php

namespace App\Models\attendance;

use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Model;

class Regularization extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date' => 'date:Y-m-d'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}

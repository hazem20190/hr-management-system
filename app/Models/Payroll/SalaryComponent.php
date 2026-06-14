<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SalaryComponent extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['fixed_amount' => 'decimal:2', 'percentage_of_basic' => 'decimal:2'];


    public function employeeSalaries(): BelongsToMany
    {
        return $this->belongsToMany(EmployeeSalary::class, 'employee_salary_salary_component');
    }
}
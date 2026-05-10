<?php

namespace App\Models\performance;

use Illuminate\Database\Eloquent\Model;

class IndicatorRating extends Model
{
    protected $guarded = ['id'];

    public function employeeReview()
    {
        return $this->belongsTo(EmployeeReview::class, 'employee_review_id', 'id');
    }

    public function indicator()
    {
        return $this->belongsTo(Indicator::class, 'indicator_id', 'id');
    }
}

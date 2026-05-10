<?php

namespace App\Models\performance;

use Illuminate\Database\Eloquent\Model;

class ReviewCycle extends Model
{
    protected $guarded = ['id'];

    public function employeeReviews()
    {
        return $this->hasMany(EmployeeReview::class, 'review_cycle_id', 'id');
    }
}

<?php

namespace App\Models\performance;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Indicator extends Model
{
    protected $guarded = ['id'];

    public function indicatorCategory()
    {
        return $this->belongsTo(IndicatorCategory::class, 'category_id', 'id');
    }

    public function employeeReview()
    {
        return $this->belongsTo(EmployeeReview::class, 'indicator_id', 'id');
    }

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}

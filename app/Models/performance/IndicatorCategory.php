<?php

namespace App\Models\performance;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class IndicatorCategory extends Model
{
    protected $guarded = ['id'];

    public function indicators()
    {
        return $this->hasMany(Indicator::class, 'category_id', 'id');
    }

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn ($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}

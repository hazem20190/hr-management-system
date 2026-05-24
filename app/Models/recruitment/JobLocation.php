<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class JobLocation extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['remote_work' => 'boolean'];


    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'job_location_id', 'id');
    }
}
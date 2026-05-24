<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class InterviewRound extends Model
{
    protected $guarded = ['id'];

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id', 'id');
    }

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}
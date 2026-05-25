<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Question extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['required' => 'boolean'];

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function jobPostings()
    {
        return $this->belongsToMany(JobPosting::class, 'job_posting_question')->withTimestamps();
    }

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'candidate_question')->withPivot('answer')->withTimestamps();
    }
}
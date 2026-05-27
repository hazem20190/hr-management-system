<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Candidate extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date_of_birth' => 'date:Y-m-d', 'terms_and_conditions' => 'boolean'];

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }


    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id', 'id');
    }

    public function candidateSource()
    {
        return $this->belongsTo(CandidateSource::class, 'candidate_source_id', 'id');
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'candidate_question')->withPivot('answer')->withTimestamps();
    }

    public function candidateAssessment()
    {
        return $this->hasMany(CandidateAssessment::class, 'candidate_id', 'id');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'candidate_id', 'id');
    }
}
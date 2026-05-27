<?php

namespace App\Models\recruitment;

use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CandidateAssessment extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date' => 'date:Y-m-d'];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function date(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function scorePercentage(): Attribute
    {
        return Attribute::make(get: fn() => round(($this->score / $this->max_score) * 100) . '%');
    }
}
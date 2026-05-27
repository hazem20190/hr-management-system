<?php

namespace App\Models\recruitment;

use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Interview extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['interview_date' => 'date:Y-m-d'];

    public function interviewDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function interviewTime(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('H:i'));
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function interviewType(): BelongsTo
    {
        return $this->belongsTo(InterviewTypes::class, 'interview_type_id', 'id');
    }

    public function interviewRound(): BelongsTo
    {
        return $this->belongsTo(InterviewRound::class, 'interview_round_id', 'id');
    }

    public function interviewFeedback(): HasOne
    {
        return $this->hasOne(InterviewFeedback::class, 'interview_id', 'id');
    }
}
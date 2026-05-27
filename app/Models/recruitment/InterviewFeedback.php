<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class InterviewFeedback extends Model
{
    protected $guarded = ['id'];

    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class, 'interview_id', 'id');
    }

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function overallRating(): Attribute
    {
        return Attribute::make(get: fn() => round(($this->technical_rating + $this->communication_rating + $this->cultural_fit_rating) / 3));
    }
}
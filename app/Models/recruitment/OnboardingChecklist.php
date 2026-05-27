<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class OnboardingChecklist extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['default' => 'boolean'];


    public function checklistItems(): HasMany
    {
        return $this->hasMany(ChecklistItem::class, 'onboarding_checklist_id', 'id');
    }

    public function createdAt(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function candidateOnboardings(): HasMany
    {
        return $this->hasMany(CandidateOnboarding::class, 'onboarding_checklist_id', 'id');
    }
}
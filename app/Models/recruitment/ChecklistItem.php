<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistItem extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['required' => 'boolean'];

    public function onboardingChecklist(): BelongsTo
    {
        return $this->belongsTo(OnboardingChecklist::class, 'onboarding_checklist_id', 'id');
    }
}
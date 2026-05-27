<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewTypes extends Model
{
    protected $guarded = ['id'];


    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'interview_type_id', 'id');
    }
}
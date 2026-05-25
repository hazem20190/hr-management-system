<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Model;

class CandidateSource extends Model
{
    protected $guarded = ['id'];

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'candidate_source_id', 'id');
    }
}
<?php

namespace App\Models\recruitment;

use Illuminate\Database\Eloquent\Model;

class JobType extends Model
{
    protected $guarded = ['id'];

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'job_type_id', 'id');
    }
}
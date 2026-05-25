<?php

namespace App\Models\recruitment;

use App\Models\employee\Branch;
use App\Models\employee\Department;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Override;

class JobPosting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'skills' => 'array',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'featured_job' => 'boolean',
        'gender' => 'boolean',
        'date_of_birth' => 'boolean',
        'cover_letter' => 'boolean',
        'terms_and_conditions' => 'boolean',
        'min_salary' => 'decimal:0',
        'max_salary' => 'decimal:0',
    ];

    public function jobType()
    {
        return $this->belongsTo(JobType::class, 'job_type_id', 'id');
    }

    public function jobLocation()
    {
        return $this->belongsTo(JobLocation::class, 'job_location_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'job_posting_question')->withTimestamps();
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'job_posting_id', 'id');
    }


    #[Override]
    protected static function booted()
    {
        static::creating(function (JobPosting $jobPosting) {
            $year = now()->year;
            $count = JobPosting::whereYear('created_at', $year)->count() + 1;
            $jobPosting['code'] = 'job-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
        });
    }

    public function endDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}
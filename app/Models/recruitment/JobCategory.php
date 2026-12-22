<?php

namespace App\Models\recruitment;

use Database\Factories\Recruitment\JobCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(JobCategoryFactory::class)]
class JobCategory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
}

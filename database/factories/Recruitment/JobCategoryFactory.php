<?php

namespace Database\Factories\Recruitment;

use App\Models\Recruitment\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobCategory>
 */
class JobCategoryFactory extends Factory
{
    protected $model = JobCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'name' => fake()->unique()->jobTitle(),
            'description' => fake()->text(),
            'status' => 'active',
        ];
    }
}

<?php

namespace Tests\Feature;

use App\Models\BusinessSetting;
use App\Models\recruitment\JobCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->state(['password' => '12345', 'pwd' => '12345'])->createOne();
        $this->actingAs($this->user);

        BusinessSetting::create([
            'type' => 'language',
            'value' => json_encode([
                ['code' => 'en', 'name' => 'English', 'status' => 1],
                ['code' => 'ar', 'name' => 'Arabic',  'status' => 1],
            ]),
        ]);

    }

    public function test_open_job_category(): void
    {

        $response = $this->get(route('recruitment.job_category.list'));

        $response->assertStatus(200)
            ->assertViewIs('recruitment.job_category.list');
    }

    public function test_page_containe_job_categories(): void
    {
        JobCategory::factory(5)->create();

        $response = $this->get(route('recruitment.job_category.list'));

        $response->assertStatus(200)
            ->assertViewIs('recruitment.job_category.list')
            ->assertViewHas('jobCategory', fn ($jobCategory) => $jobCategory->count() === 5);

    }

    public function test_page_pagination_is_work(): void
    {
        JobCategory::factory(15)->create();

        $response = $this->get(route('recruitment.job_category.list'));
        $response->assertStatus(200)
            ->assertViewIs('recruitment.job_category.list')
            ->assertViewHas('jobCategory', fn ($jobCategory) => $jobCategory->count() === 10);

        $response = $this->get(route('recruitment.job_category.list').'?page=2');
        $response->assertStatus(200)
            ->assertViewIs('recruitment.job_category.list')
            ->assertViewHas('jobCategory', fn ($jobCategory) => $jobCategory->count() === 5);

    }

    public function test_create_category_page_open_successfully(): void
    {
        $response = $this->get(route('recruitment.job_category.form'));

        $response->assertStatus(200)
            ->assertViewIs('recruitment.job_category.form')
            ->assertSeeText('Job Category Name')
            ->assertViewHas('jobCategory', fn ($value) => $value === null);
    }

    public function test_add_category_data(): void
    {
        $categoryData = JobCategory::factory()->raw();
        $response = $this->post(route('recruitment.job_category.store'), $categoryData);

        $response->assertOk()
            ->assertJson(['msg' => 'Job Category created successfully']);

        $this->assertDatabaseHas('job_categories', $categoryData);
    }

    public function test_store_category_require_name(): void
    {
        $data = JobCategory::factory(['name' => ''])->raw();

        $response = $this->postJson(route('recruitment.job_category.store'), $data);
        $response->assertStatus(422)
            ->assertJsonValidationErrors('name');

        $this->assertDatabaseCount('job_categories', 0);
    }

    public function test_store_category_name_greater_than_255(): void
    {
        $data = JobCategory::factory(['name' => str_repeat('a', 256)])->raw();

        $this->postJson(route('recruitment.job_category.store'), $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');

        $this->assertDatabaseMissing('job_categories', $data);
    }

    public function test_store_category_description_greater_than_1000(): void
    {
        $data = JobCategory::factory(['name' => 'test_name', 'description' => str_repeat('a', 1001)])->raw();

        $this->postJson(route('recruitment.job_category.store'), $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors('description');

        $this->assertDatabaseMissing('job_categories', $data);
    }
}

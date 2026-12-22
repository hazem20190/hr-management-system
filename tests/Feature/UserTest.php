<?php

namespace Tests\Feature;

use App\Models\BusinessSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_user_login_success(): void
    {
        BusinessSetting::create([
            'type' => 'language',
            'value' => json_encode([
                ['code' => 'en', 'name' => 'English', 'status' => 1],
                ['code' => 'ar', 'name' => 'Arabic',  'status' => 1],
            ]),
        ]);

        // $response = $this->get('/dashboard');
        // dd($user);

        /**
         * @var User $user
         */
        $user = User::factory()->state(['password' => '12345', 'pwd' => '12345'])->create();
        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }
}

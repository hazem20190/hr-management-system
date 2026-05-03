<?php

namespace Database\Seeders;

use App\Models\BusinessSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345'),
            'pwd' => '12345',
        ]);
        BusinessSetting::create([
            'type' => 'language',
            'value' => json_encode([['code' => 'en', 'name' => 'English', 'status' => 1], ['code' => 'ar', 'name' => 'Arabic', 'status' => 1]]),
        ]);
    }
}

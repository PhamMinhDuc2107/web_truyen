<?php

namespace Database\Admin\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Admin\Models\AdminModel;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];
        for($i = 0; $i < 10; $i++) {
            $data[] = [
                // Mapping columns from your image
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password123'), // Default password
                'phone' => fake()->phoneNumber(),
                'avatar_path' => null, // Defaulting to null as per your schema
                'status' => fake()->randomElement([0, 1]), // Random status 0 or 1
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null, // Default to not deleted
            ];
        }
        AdminModel::insert($data);
    }
}

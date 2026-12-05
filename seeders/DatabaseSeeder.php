<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\contact;
use App\Models\student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    //     User::factory(10)->create();

    Student::factory(100)->create();

    //     User::factory(10)->create([
    //         'name' => 'Test User',
    //         'email' => 'test@example.com',
    //     ]);
    }
}

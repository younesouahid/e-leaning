<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Faker\Factory as Faker;

class ProfessorSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 30; $i++) {
            $user = User::create([
                'name' => $faker->name,
                'email' => "professor{$i}@example.com",
                'password' => Hash::make('password'), // default password
            ]);

            $user->assignRole('professor'); // Spatie role assignment
        }
    }
}

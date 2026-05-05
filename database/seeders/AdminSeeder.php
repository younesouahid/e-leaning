<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the role if it doesn't exist

        // Create the user
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'], // Check if exists by email
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'), // Change this password
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'professo@example.com'], // Check if exists by email
            [
                'name' => 'Professor',
                'password' => bcrypt('password123'), // Change this password
            ]
        );

        // Assign the role to the user
        $user2->assignRole('professor');
        $user->assignRole('admin');
    }
}

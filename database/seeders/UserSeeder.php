<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@example.com',
            ],
            [
                'name' => 'Admin',
                'password' => 'password', // for testing purposes only, uses bcrypt in User model mutator
            ]
        );

        $admin->assignRole('admin');

        $manager = User::firstOrCreate(
            [
                'email' => 'manager@example.com',
            ],
            [
                'name' => 'Manager',
                'password' => 'password', // for testing purposes only, uses bcrypt in User model mutator
            ]
        );

        $manager->assignRole('manager');

        // User::factory(3)->create()->each(function (User $user) {
        //     $user->assignRole('manager');
        // });
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
<<<<<<< HEAD
use Illuminate\Support\Facades\Hash; 
=======
>>>>>>> 4c9f756 (initial project)
use App\Models\User;

class UserSeeder extends Seeder
{
<<<<<<< HEAD
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Arif',
                'email' => 'arif@gmail.com',
                'password' => Hash::make('090923'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']], 
                $user
            );
        }
    }
}
=======
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert beberapa user untuk testing
        User::create([
            'user' => 'admin',
            'password' => '12345',
        ]);

        User::create([
            'user' => 'arif',
            'password' => '090923',
        ]);

        User::create([
            'user' => 'jane',
            'password' => 'secret',
        ]);
    }
}
>>>>>>> 4c9f756 (initial project)

<?php

namespace Database\Seeders;

<<<<<<< HEAD
=======
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
>>>>>>> 4c9f756 (initial project)
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
<<<<<<< HEAD
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SaleSeeder::class,
        ]);
    }
}
=======
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // Panggil UserSeeder
        $this->call([
        UserSeeder::class,
        ]);
    }
}
>>>>>>> 4c9f756 (initial project)

<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create default users for testing
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@example.test'],
            ['name' => 'Admin User', 'password' => bcrypt('secret'), 'is_admin' => true]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'user@example.test'],
            ['name' => 'Regular User', 'password' => bcrypt('secret'), 'is_admin' => false]
        );
    }
}

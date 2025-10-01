<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@library.com',
            'password' => Hash::make('password'),
            'is_admin' => true
        ]);
        
        // Create member user
        User::create([
            'name' => 'Member User',
            'email' => 'member@library.com',
            'password' => Hash::make('password'),
            'is_admin' => false
        ]);
        
        // Run the category seeder
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
        ]);
    }
}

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
            'role' => 'admin',
            'phone_number' => '081234567890',
            'address' => 'Jakarta, Indonesia'
        ]);
        
        // Create librarian/staff user
        User::create([
            'name' => 'Pustakawan Library',
            'email' => 'pustakawan@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'phone_number' => '081234567891',
            'address' => 'Jakarta, Indonesia'
        ]);
        
        // Create another librarian
        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'phone_number' => '081234567892',
            'address' => 'Bandung, Indonesia'
        ]);
        
        // Create member user
        User::create([
            'name' => 'Member User',
            'email' => 'member@library.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'phone_number' => '081234567893',
            'address' => 'Surabaya, Indonesia'
        ]);
        
        // Run the category seeder
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
        ]);
    }
}

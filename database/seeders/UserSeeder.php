<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@mebel.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat Customer Contoh
        User::create([
            'name' => 'Zulfan Customer',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'customer',
        ]);
    }
}

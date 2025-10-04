<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ResetUserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus user lama dan buat baru
        User::where('email', 'test@example.com')->delete();
        
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        echo "User created: test@example.com / password\n";
    }
}
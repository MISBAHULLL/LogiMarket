<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $name = env('ADMIN_NAME', 'Admin');
        $password = env('ADMIN_PASSWORD', 'Admin@12345');

        $values = [
            'name' => $name,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $values['role'] = 'admin';
        }
        if (Schema::hasColumn('users', 'user_type')) {
            $values['user_type'] = 'admin';
        }
        if (Schema::hasColumn('users', 'is_admin')) {
            $values['is_admin'] = true;
        }

        User::updateOrCreate(['email' => $email], $values);

        $this->command?->info("Admin user ensured: {$email}");
    }
}

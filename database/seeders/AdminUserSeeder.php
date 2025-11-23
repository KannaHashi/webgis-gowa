<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@webgis-gowa.com'],
            [
                'name' => 'Administrator WebGIS',
                'email' => 'admin@webgis-gowa.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create regular user
        User::updateOrCreate(
            ['email' => 'user@webgis-gowa.com'],
            [
                'name' => 'User WebGIS',
                'email' => 'user@webgis-gowa.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin and User accounts created successfully!');
        $this->command->info('Admin: admin@webgis-gowa.com / admin123');
        $this->command->info('User: user@webgis-gowa.com / user123');
    }
}

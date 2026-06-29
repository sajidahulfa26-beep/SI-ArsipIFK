<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'username' => 'admin',
            ],
            [
                'name' => 'Administrator',
                'email' => 'admin@ifk-malang.go.id',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            [
                'username' => 'staf01',
            ],
            [
                'name' => 'Staf IFK',
                'email' => 'staf@ifk-malang.go.id',
                'password' => bcrypt('staf123'),
                'role' => 'staf',
                'is_active' => true,
            ]
        );
    }
}


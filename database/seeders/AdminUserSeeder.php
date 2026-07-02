<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin MENWA',
            'email' => 'admin@menwa.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status_keanggotaan' => 'aktif',
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Administrateur
        \App\Models\User::create([
            'name' => 'Admin Chez Balmain',
            'email' => 'admin@chezbalmain.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Clients de test
        \App\Models\User::create([
            'name' => 'Ahmed El Mansouri',
            'email' => 'ahmed@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'Youssef Bennani',
            'email' => 'youssef@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'Karim Alami',
            'email' => 'karim@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'Omar Tazi',
            'email' => 'omar@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);
    }
}

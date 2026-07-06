<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::updateOrCreate([
            'email' => 'admin@fdss.test',
        ], [
            'name' => 'Admin FDSS',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Kepala Desa User
        User::updateOrCreate([
            'email' => 'kepala@desa.test',
        ], [
            'name' => 'Kepala Desa A',
            'password' => Hash::make('password'),
            'role' => 'kepala_desa',
        ]);
    }
}

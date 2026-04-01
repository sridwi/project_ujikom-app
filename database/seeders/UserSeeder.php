<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash; 
use Illuminate\Database\Seeder;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'name' => 'relina agustina',
        'username' => 'relina',
        'email' => 'relinaagustina22@gmail.com',
        'password' => Hash::make('relina22'),
        'role' => 'petugas'
    ]);

    User::create([
        'name' => 'siti nurhaliza',
        'username' => 'siti nur',
        'email' => 'sitinur@gmail.com',
        'password' => Hash::make('siti09'),
        'role' => 'kepala_perpustakaan'
    ]);
    }
}

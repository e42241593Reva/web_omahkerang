<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Admin 1: Owner
        User::create([
            'name' => 'Owner Omah Kerang',
            'username' => 'admin1',
            'password' => Hash::make('rahasia12'), // Passwordnya 'rahasia123'
            'role' => 'admin',
        ]);

        // Admin 2: Manajer
        User::create([
            'name' => 'Manajer Resto',
            'username' => 'admin2',
            'password' => Hash::make('rahasia123'), // Passwordnya 'kerangenak'
            'role' => 'admin',
        ]);

        // Admin 3: Kasir/Staff
        User::create([
            'name' => 'Staff Admin',
            'username' => 'admin3',
            'password' => Hash::make('rahasia1234'), // Passwordnya 'admin123'
            'role' => 'admin',
        ]);
    }
}
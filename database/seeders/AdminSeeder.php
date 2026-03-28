<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@hospital.com',
            'password' => Hash::make('admin123456'),
        ]);

        $admin->assignRole('Admin');

        // Create one Doctor account for testing
        $doctor = User::create([
            'name'     => 'Dr. John Smith',
            'email'    => 'doctor@hospital.com',
            'password' => Hash::make('doctor123456'),
        ]);

        $doctor->assignRole('Doctor');

        // Create one Receptionist account for testing
        $receptionist = User::create([
            'name'     => 'Jane Receptionist',
            'email'    => 'receptionist@hospital.com',
            'password' => Hash::make('recept123456'),
        ]);

        $receptionist->assignRole('Receptionist');
    }
}
<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@hms.com',
            'password' => Hash::make('password'),
            'cnic' => '1111111111111',
        ]);
        $admin->assignRole('Admin');

        // 2. Create Doctor
        $doctor = User::create([
            'name' => 'Dr. Smith',
            'email' => 'doctor@hms.com',
            'password' => Hash::make('password'),
            'cnic' => '2222222222222',
        ]);
        $doctor->assignRole('Doctor');

        // 3. Create Patient
        $patient = User::create([
            'name' => 'John Doe',
            'email' => 'patient@hms.com',
            'password' => Hash::make('password'),
            'cnic' => '3333333333333',
        ]);
        $patient->assignRole('Patient');
    }
}

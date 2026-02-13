<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\BusCompany;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@test.com',
            'password' =>1234,
            'role' => 'admin',
        ]);

        // Passengers
        User::create([
            'name' => 'John Passenger',
            'email' => 'john@test.com',
            'password' =>1234,
            'role' => 'passenger',
        ]);

        User::create([
            'name' => 'Mary Passenger',
            'email' => 'mary@test.com',
            'password' =>1234,
            'role' => 'passenger',
        ]);

         User::create([
            'name' => 'Volcano Express Admin',
            'email' => 'company1@test.com',
            'password' =>1234,
            'role' => 'company',
            'bus_company_id' => 1,
        ]);
         User::create([
            'name' => 'Rwanda Express Admin',
            'email' => 'company2@test.com',
            'password' =>1234,
            'role' => 'company',
            'bus_company_id' => 2,
        ]);


    }
}

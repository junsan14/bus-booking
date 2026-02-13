<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BusCompany;

class BusCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            'Volcano Express',
            'Kigali Coach',
            'Rwanda Express',
            'Virunga Lines',
            'Horizon Bus',
            'Nyungwe Transport',
            'Akagera Express',
            'Intare Bus',
            'Isonga Travel',
            'Muhabura Coaches',
        ];

        foreach ($companies as $index => $name) {
            BusCompany::create([
                'name' => $name,
                'phone' => '07880000' . ($index + 1),
            ]);
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\BusCompany;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $companies = BusCompany::all();

        foreach ($companies as $company) {

            for ($i = 1; $i <= 3; $i++) {

                Bus::create([
                    'bus_company_id' => $company->id,
                    'name' => $company->name . " Bus " . $i,
                    'capacity' => rand(25, 50),
                ]);

            }
        }
    }
}
